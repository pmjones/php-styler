<?php
declare(strict_types=1);

namespace PhpStyler;

use PhpStyler\Token\AClosingStructure;
use PhpStyler\Token\AComment;
use PhpStyler\Token\ADocblock;
use PhpStyler\Token\AnOpeningStructure;
use PhpStyler\Token\ASplittable;
use PhpStyler\Token\AToken;
use PhpStyler\Token\TSplit;
use PhpStyler\Token\TSplitFluent;
use PhpStyler\Token\TSplitOperator;

class Splitter
{
    /**
     * @param array<string, list<string>> $annotationScopes
     */
    public function __construct(
        private LineFactory $lineFactory = new LineFactory(),
        private array $annotationScopes = [],
    ) {
    }

    /**
     * @param Line[] $lines
     * @return Line[]
     */
    public function split(array $lines) : array
    {
        $lines = $this->detectExpansiveAnnotations($lines);
        $this->pinAnnotatedLines($lines);
        $this->indentContinuations($lines);
        $lines = $this->splitOpenBrackets($lines);
        $lines = $this->normalizeIndents($lines);
        $result = $this->splitEachLine($lines);
        $fromLine = 0;

        while (true) {
            $tokenLineMap = Line::buildTokenLineMap(
                array_slice($result, $fromLine, null, true),
            );

            $expanded = $this->findAndApplyOpenerCloserSplit(
                $result,
                $tokenLineMap,
                $fromLine,
            );

            if ($expanded === null) {
                break;
            }

            [$result, $fromLine] = $expanded;
        }

        $result = $this->normalizeIndents($result);
        $result = $this->expandCommas($result);
        $result = $this->resplitLongLines($result);
        return $result;
    }

    /**
     * Splits each line, and moves each piece as far as the split moved the
     * innermost bracket or brace it starts in, opened on an earlier line.
     * A bracket or brace lands with the piece that holds it, or, after a
     * closer that a later split breaks before, with that closer's opener.
     * Each line moves before it splits, so that it splits at the indent it
     * lands on.
     *
     * @param Line[] $lines
     * @return Line[]
     */
    private function splitEachLine(array $lines) : array
    {
        $result = [];
        $pendingClosers = [];
        $open = [];
        $before = [];
        $after = [];

        foreach ($lines as $line) {
            $indent = $line->indent;
            $was = $this->indentsAt($line, $before);
            $closers = $line->earlierOpeners();
            $line->indent += $this->shiftOf(end($open) ?: null, $before, $after);
            $start = $line->indent;
            $opened = [];

            foreach ($this->splitLine($line, count($pendingClosers)) as $piece) {
                $first = $piece->firstContentToken();
                $at = $was[$first?->splObjectId() ?? -1] ?? $indent;
                $shift = $this->shiftOf(end($open) ?: null, $before, $after);
                $piece->indent += $at - $start + $shift;
                $level = $piece->indent;

                foreach ($piece->getTokens() as $token) {
                    $id = $token->splObjectId();
                    unset($pendingClosers[$id]);
                    $opener = $token->openingToken;

                    if ($opener !== null) {
                        if ($token !== $first && isset($closers[$id])) {
                            $level = $was[$id]
                                + $this->shiftOf($opener, $before, $after);
                        }

                        unset($opened[$opener->splObjectId()]);
                        $k = array_search($opener, $open, true);

                        if ($k !== false) {
                            array_splice($open, (int) $k);
                        }
                    }

                    if ($token->closingToken !== null) {
                        $opened[$id] = $token;
                        $before[$id] = $was[$id];
                        $after[$id] = $level;
                    }
                }

                foreach ($piece->splitOpenerClosers() as $closer) {
                    $pendingClosers[$closer->splObjectId()] = true;
                }

                $result[] = $piece;
            }

            array_push($open, ...array_values($opened));
        }

        return $result;
    }

    /**
     * How far the split moved a bracket or brace, if any.
     *
     * @param array<int, int> $before
     * @param array<int, int> $after
     */
    private function shiftOf(?AToken $opener, array $before, array $after) : int
    {
        if ($opener === null) {
            return 0;
        }

        $id = $opener->splObjectId();
        return $after[$id] - $before[$id];
    }

    /**
     * @return Line[]
     */
    private function splitLine(Line $line, int $pendingIndent = 0) : array
    {
        $lines = [$line];

        if ($line->hasEchoTag()) {
            return $lines;
        }

        if (! $line->forceExpand && $line->hasInteriorComment()) {
            $line->forceExpand = true;
            $line->forcedByComment = true;
        }

        if (
            ! $line->forceExpand
            && (
                $this->lineFactory->lineLen === 0
                || $line->length() <= $this->lineFactory->lineLen
                || $this->fitsAfterOpenerSplit($line, $pendingIndent)
            )
        ) {
            return $lines;
        }

        $split = $line->forcedByComment
            ? $this->splitAfterLeadingComment($line)
            : null;

        $split ??= $line->forcedByComment
            ? $this->splitAtTopLevelLineComments($line)
            : null;

        $split ??= $this->trySplit($line);
        $split ??= $this->splitAtInteriorLineComments($line);

        if ($split === null) {
            return $lines;
        }

        $lines = [];
        $openers = $this->enclosingOpeners($line, $split);
        $shifts = [];

        foreach ($split as $n => $splitLine) {
            if ($splitLine->forcedByComment && ! $splitLine->hasInteriorComment()) {
                $splitLine->forceExpand = false;
                $splitLine->forcedByComment = false;
            }

            $given = $splitLine->indent;
            $splitLine->indent += $shifts[$openers[$n]] ?? 0;

            foreach ($this->splitLine($splitLine, $pendingIndent) as $subLine) {
                foreach ($subLine->getTokens() as $token) {
                    if ($token->isOpener()) {
                        $shifts[$token->splObjectId()] = $subLine->indent - $given;
                    }
                }

                $lines[] = $subLine;
            }
        }

        return $lines;
    }

    /**
     * The id of the innermost opener that each piece of the split starts
     * inside, or 0 for none, keyed by piece, so that a piece can follow the
     * line its opener lands on.
     *
     * @param Line[] $split
     * @return int[]
     */
    private function enclosingOpeners(Line $line, array $split) : array
    {
        $tokens = $line->getTokens();
        $open = [];
        $result = [];
        $pos = 0;

        foreach ($split as $n => $piece) {
            $start = $line->findTokenIndex($piece->getTokens()[0]) ?? $pos;

            for (; $pos < $start; $pos ++) {
                $token = $tokens[$pos];
                $top = end($open);

                if ($token->isOpener()) {
                    $open[] = $token;
                } elseif ($top !== false && $token === $top->closingToken) {
                    array_pop($open);
                }
            }

            $top = end($open);
            $result[$n] = $top === false ? 0 : $top->splObjectId();
        }

        return $result;
    }

    private function fitsAfterOpenerSplit(Line $line, int $pendingIndent) : bool
    {
        $indent = $line->indent + $pendingIndent;
        $i = array_key_first($line->splitOpenerClosers());

        if ($i === null) {
            $whole = $line->slice(0, null, $indent, $line->isExpanded);
            return $whole->length() <= $this->lineFactory->lineLen;
        }

        $before = $line->slice(0, $i + 1, $indent, $line->isExpanded);
        $after = $line->slice($i + 1, null, $indent + 1, false);

        return $before->length() <= $this->lineFactory->lineLen
            && $this->fitsAfterOpenerSplit($after, 0);
    }

    /**
     * @return ?Line[]
     */
    private function trySplit(Line $line) : ?array
    {
        $strategies = [];

        // Token-based split groups (operators, commas, etc.)
        foreach ($line->collectSplitGroups() as $group) {
            $strategies[$group['priority']] = fn ()
                => $this->splitAtPositions(
                    $line,
                    $group['positions'],
                    $group['continuation'],
                );
        }

        // Expansion strategies from opener tokens
        $hasFluent = isset($strategies[ASplittable::FLUENT])
            || $line->hasFluentSplits(minCount: 2);

        foreach ($line->collectExpansionPairs() as $priority => $pair) {
            // Skip bracket expansion when fluent splits exist
            if ($hasFluent && $priority === ASplittable::BRACKET) {
                continue;
            }

            $strategies[$priority] ??= fn () => $this->splitAtParens($line, $pair);
        }

        ksort($strategies);

        foreach ($strategies as $strategy) {
            $split = $strategy();

            if ($split !== null) {
                return $split;
            }
        }

        return null;
    }

    /**
     * A line comment outside the line's own brackets ends the line there,
     * unless the line is a list to split into items or some split already
     * falls at the comment, before it or just past the operator it follows:
     * the comment forces no other split of the line. What follows the
     * comment continues the line, unless it follows an operator or closes a
     * block, or opens one.
     *
     * @return ?Line[]
     */
    private function splitAtTopLevelLineComments(Line $line) : ?array
    {
        $breaks = $line->lineCommentBreaks($line->getTopLevelTokens());

        if ($breaks === []) {
            return null;
        }

        $tokens = $line->getTokens();
        $lastIdx = $line->lastContentIndex();
        $falls = [];

        foreach ($breaks as $break) {
            $falls[] = $this->nextContentIndex($tokens, $break);
        }

        $operatorSplits = $this->operatorSplits($tokens, $breaks);

        foreach ($line->getTopLevelTokens() as $pos => $token) {
            if (
                $pos > 0
                && $token instanceof TSplit
                && (
                    in_array($this->nextContentIndex($tokens, $pos), $falls, true)
                    || in_array($pos, $operatorSplits, true)
                )
            ) {
                return null;
            }
        }

        foreach ($line->collectSplitGroups() as $group) {
            foreach ($group['positions'] as $pos) {
                if (! $group['continuation'] && $pos < $lastIdx) {
                    return null;
                }
            }
        }

        if ($this->hasListAtComment($line, $breaks)) {
            return null;
        }

        $prev = $this->prevContentIndex($tokens, $breaks[0] - 2);

        return $this->splitAtPositions(
            $line,
            $breaks,
            $this->operatorSplits($tokens, [$breaks[0]]) === []
                && ! $tokens[$prev] instanceof AClosingStructure
                && ! $tokens[$falls[0]] instanceof AnOpeningStructure,
        );
    }

    /**
     * Whether a split that makes list items falls at the bracket level of a
     * line comment, before the line's last content.
     *
     * @param int[] $breaks
     */
    private function hasListAtComment(Line $line, array $breaks) : bool
    {
        $levels = $line->bracketLevels();
        $lastIdx = $line->lastContentIndex();
        $commentLevels = [];

        foreach ($breaks as $break) {
            $commentLevels[] = $levels[$break - 1];
        }

        foreach ($line->getTopLevelTokens() as $pos => $token) {
            if (
                $pos > 0
                && $pos < $lastIdx
                && $token instanceof TSplit
                && ! $token->continuation()
                && in_array($levels[$pos], $commentLevels, true)
            ) {
                return true;
            }
        }

        return false;
    }

    /**
     * The position of the split before each operator that a line comment
     * just before a break directly follows.
     *
     * @param AToken[] $tokens
     * @param int[] $breaks
     * @return int[]
     */
    private function operatorSplits(array $tokens, array $breaks) : array
    {
        $splits = [];

        foreach ($breaks as $break) {
            $operator = $this->prevContentIndex($tokens, $break - 2);
            $split = $tokens[$operator - 1] ?? null;

            if (
                $split instanceof TSplitOperator || $split instanceof TSplitFluent
            ) {
                $splits[] = $operator - 1;
            }
        }

        return $splits;
    }

    /**
     * @param AToken[] $tokens
     */
    private function nextContentIndex(array $tokens, int $pos) : int
    {
        while (isset($tokens[$pos]) && ! $tokens[$pos]->isContent()) {
            $pos ++;
        }

        return $pos;
    }

    /**
     * @param AToken[] $tokens
     */
    private function prevContentIndex(array $tokens, int $pos) : int
    {
        while ($pos > 0 && ! $tokens[$pos]->isContent()) {
            $pos --;
        }

        return $pos;
    }

    /**
     * A line comment that starts a forced line, as after an opener, ends
     * its own line before anything else on the line is split.
     *
     * @return ?Line[]
     */
    private function splitAfterLeadingComment(Line $line) : ?array
    {
        $tokens = $line->getTokens();
        $first = 0;

        while (! $tokens[$first]->isContent()) {
            $first ++;
        }

        if (
            ! $tokens[$first] instanceof AComment
            || $first === $line->lastContentIndex()
            || str_starts_with($tokens[$first]->text, '/*')
        ) {
            return null;
        }

        return $this->splitAtPositions($line, [$first + 1], false);
    }

    /**
     * @return ?Line[]
     */
    private function splitAtInteriorLineComments(Line $line) : ?array
    {
        $positions = $line->lineCommentBreaks($line->getTokens());

        if ($positions === []) {
            return null;
        }

        return $this->splitAtPositions($line, $positions, false);
    }

    /**
     * @param AToken[] $tokens
     */
    private function positionPastTrailingComment(array $tokens, int $pos) : int
    {
        $peek = $pos;

        while (isset($tokens[$peek]) && ! $tokens[$peek]->isContent()) {
            $peek ++;
        }

        if (isset($tokens[$peek]) && $tokens[$peek] instanceof AComment) {
            return $peek + 1;
        }

        return $pos;
    }

    /**
     * @param AToken[] $tokens
     */
    private function advancePastComma(array $tokens, int $commaPos) : int
    {
        $pos = $commaPos + 1;

        while (isset($tokens[$pos]) && $tokens[$pos] instanceof TSplit) {
            $pos ++;
        }

        $advanced = $this->positionPastTrailingComment($tokens, $pos);

        // @codeCoverageIgnoreStart
        // defensive: the trailing-comment branch only fires when
        // positionPastTrailingComment sees a comment after whitespace-only
        // tokens followed by content — not seen in practice yet
        if ($advanced > $pos) {
            $check = $advanced;

            while (isset($tokens[$check]) && ! $tokens[$check]->isContent()) {
                $check ++;
            }

            if (isset($tokens[$check])) {
                return $advanced;
            }
        }

        // @codeCoverageIgnoreEnd

        return $pos;
    }

    /**
     * @param AToken[] $tokens
     */
    private function hasTopLevelOpener(array $tokens) : bool
    {
        $depth = 0;

        foreach ($tokens as $token) {
            if ($token->isOpener()) {
                if ($depth === 0) {
                    return true;
                }

                // @codeCoverageIgnoreStart
                // defensive: the first opener returns true at depth 0, so
                // nested-opener counting is only exercised by segments that
                // start mid-expression
                $depth ++;
                // @codeCoverageIgnoreEnd
            } elseif ($token->openingToken !== null) {
                // @codeCoverageIgnoreStart
                $depth --;
                // @codeCoverageIgnoreEnd
            }
        }

        return false;
    }

    /**
     * Split a line before each of the given positions.
     * With continuation=true, first segment keeps original indent, rest get continuation indent.
     * With continuation=false, all segments keep original indent.
     *
     * @param int[] $positions
     * @return ?Line[]
     */
    private function splitAtPositions(
        Line $line,
        array $positions,
        bool $continuation,
    ) : ?array
    {
        $tokens = $line->getTokens();
        $indent = $line->indent;

        $contIndent = $continuation
            ? $line->continuationIndentAt($positions[0])
            : $indent;

        $lead = $tokens[0];

        if ($line->firstContentToken()?->openingToken !== null) {
            $lead = $line->source()->brokenLead ?? $lead;
        }

        $split = $tokens[$positions[0]];
        $inBracket = $line->opensBefore($positions[0]);
        $pastBracket = ($line->bracketLevels()[$positions[0]] ?? 0) < 0;

        if (
            $continuation
            && $lead instanceof TSplit
            && $lead->continuation()
            && ! $inBracket
        ) {
            $contIndent = $split instanceof TSplit
                && $split->splitPriority() === $lead->splitPriority()
                && $split->depth === $lead->depth
                ? $indent
                : $indent + 1;
        } elseif ($continuation && $split instanceof TSplitFluent) {
            $contIndent = $indent + 1;
        }

        $lines = [];
        $prevStart = 0;
        $start = 0;

        foreach ($positions as $pos) {
            // @codeCoverageIgnoreStart
            // defensive: positions come from collectSplitGroups which yields
            // strictly increasing indices
            if ($pos < $start) {
                continue;
            }

            // @codeCoverageIgnoreEnd

            $end = $this->positionPastTrailingComment($tokens, $pos);

            if (! $line->mayBreakAt($end)) {
                continue;
            }

            $segment = array_slice($tokens, $start, $end - $start);

            $content = array_filter(
                $segment,
                fn (AToken $token) : bool => $token->isContent(),
            );

            if ($content === []) {
                continue;
            }

            $segLine = $line->slice(
                $start,
                $end - $start,
                $start === 0 ? $indent : $contIndent,
                $start === 0 && $pastBracket && $line->isExpanded,
            );

            if (
                $start === 0
                && ! $inBracket
                && $contIndent > $indent
                && $this->lineFactory->lineLen > 0
                && $segLine->length() > $this->lineFactory->lineLen
                && $this->hasTopLevelOpener($segment)
            ) {
                $segLine->extraParenIndent = 1;
            }

            $lines[] = $segLine;
            $prevStart = $start;
            $start = $end;
        }

        // Remaining tokens
        if ($start < count($tokens)) {
            $segLine = $line->slice($start, null, $contIndent, false);

            if ($segLine->contentTokenCount() > 0 || $lines === []) {
                $lines[] = $segLine;
            } else {
                $prev = array_pop($lines);
                $lines[] = $line->slice($prevStart, null, $prev->indent, false);
            }
        }

        if (count($lines) <= 1) {
            return null;
        }

        return $lines;
    }

    /**
     * @param array{int, int} $pair
     * @return ?Line[]
     */
    private function splitAtParens(Line $line, array $pair) : ?array
    {
        [$openerPos, $closerPos] = $pair;

        if (
            ! $line->mayBreakAt($openerPos + 1) || ! $line->mayBreakAt($closerPos)
        ) {
            return null;
        }

        $indent = $line->indent;
        $extra = $line->extraParenIndent;
        $beforeLine = $line->slice(0, $openerPos + 1, $indent, false);
        $afterLine = $line->slice($closerPos, null, $indent + $extra, false);

        if ($closerPos === $openerPos + 1) {
            return [$beforeLine, $afterLine];
        }

        $contentLine = $line->slice(
            $openerPos + 1,
            $closerPos - $openerPos - 1,
            $indent + 1 + $extra,
            Line::isExpandedInside($line->getTokens()[$openerPos]),
        );

        return [$beforeLine, $contentLine, $afterLine];
    }

    /**
     * @param Line[] $lines
     * @return Line[]
     */
    private function detectExpansiveAnnotations(array $lines) : array
    {
        $markNext = false;

        foreach ($lines as $line) {
            if ($markNext && ! $line->isBlank()) {
                $line->forceExpand = true;
                $line->expandSingletons = true;
                $markNext = false;
                continue;
            }

            foreach ($line->getTokens() as $token) {
                if (
                    $token instanceof ADocblock
                    && $token->getDocblock()->hasTag('php-styler-expansive')
                ) {
                    $markNext = true;
                    break;
                }
            }
        }

        return $lines;
    }

    /**
     * Indents each line that an own-line comment broke off its statement,
     * and the comment lines above it, as a continuation of the statement,
     * with the lines inside the brackets and braces it opens, and those
     * opened on them in turn.
     *
     * @param Line[] $lines
     */
    private function indentContinuations(array $lines) : void
    {
        $prev = null;
        $prevIndex = 0;
        $openIndents = [];
        $moved = [];

        foreach ($lines as $index => $line) {
            if ($line->isBlank() || $line->lastNonCommentToken() === null) {
                continue;
            }

            $inBracket = in_array($line->indent, $openIndents, true);

            foreach ($line->getTokens() as $token) {
                if ($token->isOpener()) {
                    $closerId = $token->closingToken->splObjectId();
                    $openIndents[$closerId] = $line->indent;
                }

                unset($openIndents[$token->splObjectId()]);
            }

            if (
                $prev !== null
                && ! $inBracket
                && ($line->startsWithContinuation() || $prev->endsWithOperator())
            ) {
                $line->isExpanded = true;
                $moved[] = (int) $index;
                $broken = array_slice($lines, $prevIndex + 1, $index - $prevIndex);
                Line::shiftBy($broken, 1);
            }

            $prev = $line;
            $prevIndex = (int) $index;
        }

        $tokenLineMap = Line::buildTokenLineMap($lines);

        foreach ($moved as $index) {
            $last = $index;

            for ($i = $index; $i <= $last; $i ++) {
                foreach ($lines[$i]->getTokens() as $token) {
                    $closerId = $token->closingToken?->splObjectId() ?? -1;
                    $last = max($last, $tokenLineMap[$closerId] ?? $i);
                }
            }

            $span = array_slice($lines, $index, $last - $index + 1);
            $lead = $lines[$index]->getTokens()[0];

            if ($lead instanceof TSplit) {
                foreach (array_slice(Line::atLevel($span), 1) as $line) {
                    $line->brokenLead = $lead;
                }
            }

            Line::shiftBy(array_slice($span, 1), 1);
        }
    }

    /**
     * Marks the tokens of each source line that an annotation scopes: the
     * line an annotation ends, or the line after an annotation on its own.
     *
     * @param Line[] $lines
     */
    private function pinAnnotatedLines(array $lines) : void
    {
        $pinned = [];
        $codeLine = null;

        foreach ($lines as $line) {
            foreach ($line->getTokens() as $token) {
                if ($token->line < 1) {
                    continue;
                }

                if (! $token instanceof ADocblock) {
                    $codeLine = $token->lastLine();
                    continue;
                }

                $docblock = $token->getDocblock();

                if ($codeLine === $token->line) {
                    if ($docblock->coversSameLine($this->annotationScopes)) {
                        $pinned[$token->line] = true;
                    }
                } elseif ($docblock->coversNextLine($this->annotationScopes)) {
                    $pinned[$token->lastLine() + 1] = true;
                }
            }
        }

        if ($pinned === []) {
            return;
        }

        foreach ($lines as $line) {
            foreach ($line->getTokens() as $token) {
                $token->pinned = isset($pinned[$token->line]);
            }
        }
    }

    /**
     * Splits lines after an opener whose closer is on a later line, and
     * before that closer, so that the bracket's contents split as those of
     * any expanded bracket.
     *
     * @param Line[] $lines
     * @return Line[]
     */
    private function splitOpenBrackets(array $lines) : array
    {
        $tokenLineMap = Line::buildTokenLineMap($lines);
        $closers = [];
        $result = [];

        foreach ($lines as $index => $line) {
            $expanded = $line->isExpanded;
            $starts = [0 => $expanded];
            $held = false;

            foreach (array_values($line->getTokens()) as $i => $token) {
                $id = $token->splObjectId();

                if (isset($closers[$id])) {
                    $expanded = $closers[$id];
                    $starts[$i] = $expanded;
                }

                if ($held || ! $token->isOpener()) {
                    continue;
                }

                $closer = $token->closingToken;
                $closerLineIndex = $tokenLineMap[$closer->splObjectId()] ?? $index;
                $closerLine = $lines[$closerLineIndex];

                if ($closerLine === $line) {
                    continue;
                }

                if (! $this->mayExpandAt($line, $i, $closerLine, $closer)) {
                    $held = true;
                    continue;
                }

                $closers[$closer->splObjectId()] = $expanded;
                $starts[$i + 1] = $expanded;
            }

            $positions = array_keys($starts);

            foreach ($positions as $n => $start) {
                $end = $positions[$n + 1] ?? null;
                $length = $end === null ? null : $end - $start;

                $piece = $positions === [0]
                    ? $line
                    : $line->slice($start, $length, $line->indent, $starts[$start]);

                $result[] = $piece;
            }
        }

        return $result;
    }

    /**
     * Whether the line may break after the opener at $i and before its
     * closer, without first splitting at the chain that leads to the opener.
     */
    private function mayExpandAt(
        Line $line,
        int $i,
        Line $closerLine,
        AToken $closer,
    ) : bool
    {
        return $i < $line->lastContentIndex()
            && $line->mayBreakAt($i + 1)
            && $closerLine->mayBreakAt($closerLine->findTokenIndex($closer) ?? 0)
            && ! $line->chainsBefore($i);
    }

    /**
     * @param Line[] $lines
     * @return Line[]
     */
    private function normalizeIndents(array $lines) : array
    {
        $tokenLineMap = Line::buildTokenLineMap($lines);
        $openerIndents = [];

        foreach ($lines as $lineIndex => $line) {
            $indents = $this->indentsAt($line, $openerIndents);

            foreach ($line->getTokens() as $token) {
                $id = $token->splObjectId();

                if ($token->isOpener()) {
                    $openerIndents[$id] = $indents[$id];
                }
            }

            $lastToken = $line->lastContentToken();
            $held = null;

            if ($lastToken === null || ! $lastToken->isOpener()) {
                $held = $this->heldOpenerIndex($line, $lines, $tokenLineMap);
                $lastToken = $held === null ? null : $line->getTokens()[$held];
            }

            if ($lastToken === null || ! $lastToken->isOpener()) {
                continue;
            }

            $closerId = $lastToken->closingToken->splObjectId();
            $closerLineIndex = $tokenLineMap[$closerId] ?? null;
            $firstCloserLine = $lineIndex + ($held === null ? 2 : 1);

            if ($closerLineIndex === null || $closerLineIndex < $firstCloserLine) {
                continue;
            }

            $expectedIndent = $openerIndents[$lastToken->splObjectId()] + 1;
            $closerLine = $lines[$closerLineIndex];
            $closerFirst = $closerLine->firstContentToken();

            $bumpEnd = (
                    $closerFirst !== null
                    && $closerFirst !== $lastToken->closingToken
                )
                ? $closerLineIndex + 1
                : $closerLineIndex;

            $block = [];

            for ($i = $lineIndex + 1; $i < $bumpEnd; $i ++) {
                if (! $lines[$i]->isBlank()) {
                    $block[] = $lines[$i];
                }
            }

            Line::markContents($block, $lastToken);
            Line::shiftTo($block, $expectedIndent, floor: 0);

            if ($closerFirst === $lastToken->closingToken) {
                $closerLine->indent = max($closerLine->indent, $expectedIndent - 1);
            }
        }

        return $lines;
    }

    /**
     * The index of the line's last opener, when an annotation keeps the line
     * from breaking after it or before its closer, so that the lines up to
     * the closer indent as if it had.
     *
     * @param Line[] $lines
     * @param array<int, int> $tokenLineMap
     */
    private function heldOpenerIndex(
        Line $line,
        array $lines,
        array $tokenLineMap,
    ) : ?int
    {
        $i = $line->lastOpenerIndex();
        $opener = $i === null ? null : $line->getTokens()[$i];

        if ($opener === null || ! $opener->isOpener()) {
            return null;
        }

        if (! $line->mayBreakAt($i + 1)) {
            return $i;
        }

        $closer = $opener->closingToken;
        $closerLine = $lines[$tokenLineMap[$closer->splObjectId()] ?? -1] ?? null;
        $closerIndex = $closerLine?->findTokenIndex($closer);

        return $closerIndex !== null && ! $closerLine->mayBreakAt($closerIndex)
            ? $i
            : null;
    }

    /**
     * The indent at each token of the line, keyed by token id: after the
     * line closes a bracket opened on an earlier line, the indent of that
     * bracket's opener.
     *
     * @param array<int, int> $openerIndents
     * @return array<int, int>
     */
    private function indentsAt(Line $line, array $openerIndents) : array
    {
        $openers = $line->earlierOpeners();
        $indent = $line->indent;
        $indents = [];

        foreach ($line->getTokens() as $token) {
            $opener = $openers[$token->splObjectId()] ?? null;

            if ($opener !== null) {
                $indent = $openerIndents[$opener->splObjectId()] ?? $indent;
            }

            $indents[$token->splObjectId()] = $indent;
        }

        return $indents;
    }

    /**
     * @param Line[] $lines
     * @param array<int, int> $tokenLineMap
     * @return ?array{Line[], int}
     */
    private function findAndApplyOpenerCloserSplit(
        array $lines,
        array $tokenLineMap,
        int $fromLine,
    ) : ?array
    {
        foreach (Line::eachOpener($lines, $tokenLineMap, $fromLine) as [
            $lineIndex,
            $tokenIndex,
            $closerLineIndex,
            ,
            $closer,
        ]) {
            if ($closerLineIndex === $lineIndex) {
                continue;
            }

            $line = $lines[$lineIndex];
            $closerLine = $lines[$closerLineIndex];
            $closerTokenIndex = $closerLine->findTokenIndex($closer);
            $splitsAfter = $tokenIndex < $line->lastContentIndex();
            $splitsBefore = $closerTokenIndex !== null && $closerTokenIndex > 0;

            if ($splitsBefore && ! $closerLine->mayBreakAt($closerTokenIndex)) {
                continue;
            }

            if ($splitsAfter && ! $line->mayBreakAt($tokenIndex + 1)) {
                if (! $splitsBefore || $tokenIndex !== $line->lastOpenerIndex()) {
                    continue;
                }

                $splitsAfter = false;
            }

            // Split after opener if it's not the last token on its line
            if ($splitsAfter) {
                $lines = $this->splitAfterOpener(
                    $lines,
                    $lineIndex,
                    $tokenIndex,
                    $closerLineIndex + 1,
                );

                return [$lines, $lineIndex];
            }

            // Split before closer if it's not the first token on its line
            if ($splitsBefore) {
                $lines = $this->splitBeforeCloser(
                    $lines,
                    $closerLineIndex,
                    $closerTokenIndex,
                    $line->indent,
                );

                return [$lines, $lineIndex];
            }
        }

        return null;
    }

    /**
     * @param Line[] $lines
     * @return Line[]
     */
    private function splitAfterOpener(
        array $lines,
        int $openerLineIndex,
        int $openerTokenIndex,
        int $closerLineIndex,
    ) : array
    {
        $line = $lines[$openerLineIndex];
        $tokens = $line->getTokens();
        $indent = $line->indent;
        $openerToken = $tokens[$openerTokenIndex];

        $lines[$openerLineIndex] = $line->slice(
            0,
            $openerTokenIndex + 1,
            $indent,
            false,
        );

        $afterLine = $line->slice($openerTokenIndex + 1, null, $indent + 1, false);
        array_splice($lines, $openerLineIndex + 1, 0, [$afterLine]);
        $inside = [];

        for ($i = $openerLineIndex + 2; $i <= $closerLineIndex; $i ++) {
            if ($lines[$i]->firstContentToken() === $openerToken->closingToken) {
                break;
            }

            $inside[] = $lines[$i];
        }

        Line::shiftBy($inside, 1);

        return array_values($lines);
    }

    /**
     * @param Line[] $lines
     * @return Line[]
     */
    private function splitBeforeCloser(
        array $lines,
        int $closerLineIndex,
        int $closerTokenIndex,
        int $openerIndent,
    ) : array
    {
        $line = $lines[$closerLineIndex];
        $beforeLine = $line->slice(0, $closerTokenIndex, $line->indent, false);
        $afterLine = $line->slice($closerTokenIndex, null, $openerIndent, false);

        // @codeCoverageIgnoreStart
        // defensive: splitBeforeCloser is only invoked when the closer token
        // is preceded by content on its own line, so the "merge back into
        // prior line" branch is not exercised by accepted inputs
        if ($beforeLine->contentTokenCount() === 0 && $closerLineIndex > 0) {
            $prev = $lines[$closerLineIndex - 1];

            foreach ($beforeLine->getTokens() as $token) {
                $prev->addToken($token);
            }

            $lines[$closerLineIndex] = $afterLine;
        } else {
            // @codeCoverageIgnoreEnd
            $lines[$closerLineIndex] = $beforeLine;

            array_splice($lines, $closerLineIndex + 1, 0, [$afterLine]);
        }

        return array_values($lines);
    }

    /**
     * @param Line[] $lines
     * @return Line[]
     */
    private function expandCommas(array $lines) : array
    {
        $tokenLineMap = Line::buildTokenLineMap($lines);

        // Collect all line indices that need comma splitting
        $lineIndices = [];

        foreach (Line::eachOpener($lines, $tokenLineMap) as [
            $lineIndex,
            ,
            $closerLineIndex,
        ]) {
            if ($closerLineIndex <= $lineIndex) {
                continue;
            }

            $line = $lines[$lineIndex];
            $contentIndent = $line->indent + 1;
            $foundIndent = false;

            $span = array_slice(
                $lines,
                $lineIndex + 1,
                $closerLineIndex - $lineIndex - 1,
                true,
            );

            $contents = [];

            foreach (Line::atLevel($span) as $content) {
                $contents[spl_object_id($content)] = true;
            }

            foreach ($span as $i => $content) {
                if ($content->isBlank()) {
                    continue;
                }

                if (! $foundIndent) {
                    $contentIndent = $content->indent;
                    $foundIndent = true;
                }

                if (
                    isset($contents[spl_object_id($content)])
                    && $content->findTopLevelComma() !== null
                ) {
                    $lineIndices[$i] = $contentIndent;
                }
            }
        }

        if ($lineIndices === []) {
            return $lines;
        }

        // Process from bottom to top so insertions don't affect earlier indices
        krsort($lineIndices);

        foreach ($lineIndices as $lineIndex => $openerIndent) {
            $lines = $this->splitLineAtAllCommas($lines, $lineIndex, $openerIndent);
        }

        return array_values($lines);
    }

    /**
     * @param Line[] $lines
     * @return Line[]
     */
    private function splitLineAtAllCommas(
        array $lines,
        int $lineIndex,
        int $contentIndent,
    ) : array
    {
        $line = $lines[$lineIndex];
        $tokens = $line->getTokens();
        $indent = $line->indent;
        $commaPositions = $line->findTopLevelCommas();

        // @codeCoverageIgnoreStart
        // defensive: expandCommas() only calls this when findTopLevelComma
        // reported a comma, so a follow-up findTopLevelCommas finds at least
        // one
        if ($commaPositions === []) {
            return $lines;
        }

        // @codeCoverageIgnoreEnd

        // Convert comma token positions to split points (after comma + trailing splits/comments)
        $splitPoints = [];

        foreach ($commaPositions as $commaPos) {
            $splitAt = $this->advancePastComma($tokens, $commaPos);

            if ($line->mayBreakAt($splitAt)) {
                $splitPoints[] = $splitAt;
            }
        }

        if ($splitPoints === []) {
            return $lines;
        }

        // Split at all points
        $newLines = [];
        $start = 0;

        foreach ($splitPoints as $splitAt) {
            // @codeCoverageIgnoreStart
            // defensive: advancePastComma only advances forward, so each
            // splitAt is strictly greater than the previous $start
            if ($splitAt <= $start) {
                continue;
            }

            // @codeCoverageIgnoreEnd

            $segIndent = $start === 0 ? $indent : $contentIndent;
            $length = $splitAt - $start;
            $newLines[] = $line->slice($start, $length, $segIndent, false);
            $start = $splitAt;
        }

        if ($start < count($tokens)) {
            $newLines[] = $line->slice($start, null, $contentIndent, false);
        }

        // @codeCoverageIgnoreStart
        // defensive: callers only dispatch here after confirming the line
        // has multiple top-level commas, so splitting produces >1 lines
        if (count($newLines) <= 1) {
            return $lines;
        }

        // @codeCoverageIgnoreEnd

        array_splice($lines, $lineIndex, 1, $newLines);

        $this->shiftOpenedBy(
            $lines,
            end($newLines),
            $lineIndex + count($newLines),
            $contentIndent - $indent,
        );

        return $lines;
    }

    /**
     * Moves the lines from $from on that lie inside the brackets and braces
     * $line opens and leaves open, through the line that closes the last of
     * them, by $by levels.
     *
     * @param Line[] $lines
     */
    private function shiftOpenedBy(
        array $lines,
        Line $line,
        int $from,
        int $by,
    ) : void
    {
        $open = [];

        foreach ($line->getTokens() as $token) {
            unset($open[$token->splObjectId()]);

            if ($token->closingToken !== null) {
                $open[$token->closingToken->splObjectId()] = true;
            }
        }

        $inside = [];

        for ($i = $from; $open !== [] && isset($lines[$i]); $i ++) {
            $inside[] = $lines[$i];

            foreach ($lines[$i]->getTokens() as $token) {
                unset($open[$token->splObjectId()]);
            }
        }

        Line::shiftBy($inside, $by);
    }

    /**
     * Split again any line the later passes left over the limit, now that
     * its indent is final.
     *
     * @param Line[] $lines
     * @return Line[]
     */
    private function resplitLongLines(array $lines) : array
    {
        $result = [];
        $changed = false;

        foreach ($lines as $line) {
            $split = $this->lineFactory->lineLen > 0
                && $line->length() > $this->lineFactory->lineLen
                ? $this->splitLine($line)
                : [$line];

            $changed = $changed || count($split) > 1;
            array_push($result, ...$split);
        }

        return $changed ? $this->expandCommas($result) : $result;
    }
}
