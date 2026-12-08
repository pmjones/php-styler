<?php
declare(strict_types=1);

namespace PhpStyler;

use PhpStyler\Token\ACommaListOpener;
use PhpStyler\Token\AComment;
use PhpStyler\Token\ADeferredGroupOpener;
use PhpStyler\Token\AnAssignmentOperator;
use PhpStyler\Token\AnOpeningStructure;
use PhpStyler\Token\ASplittable;
use PhpStyler\Token\ASplittableComma;
use PhpStyler\Token\ASplittableOperator;
use PhpStyler\Token\AToken;
use PhpStyler\Token\TBlankLine;
use PhpStyler\Token\TInlineHtml;
use PhpStyler\Token\TSpace;
use PhpStyler\Token\TSplit;
use PhpStyler\Token\TSplitFluent;

class Line
{
    /**
     * A blank line to put among lines like $ref.
     */
    public static function blank(Line $ref) : self
    {
        return new self(
            [new TBlankLine(AToken::SYNTHETIC, '')],
            0,
            $ref->indentStr,
            $ref->indentLen,
        );
    }

    /**
     * @param Line[] $lines
     * @return array<int, int>
     */
    public static function buildTokenLineMap(array $lines) : array
    {
        $map = [];

        foreach ($lines as $lineIndex => $line) {
            foreach ($line->getTokens() as $token) {
                $map[$token->splObjectId()] = $lineIndex;
            }
        }

        return $map;
    }

    /**
     * Whether the lines inside an opener's brackets are expanded, so that
     * their continuations take no further indent: unless the brackets hold
     * a comma list.
     */
    public static function isExpandedInside(AToken $opener) : bool
    {
        return ! $opener instanceof ACommaListOpener;
    }

    /**
     * Marks whether the lines that hold an opener's own contents are
     * expanded: when the contents are not a comma list, and the line is not
     * one of several pieces that a split made of the same line.
     *
     * @param Line[] $lines
     */
    public static function markContents(array $lines, AToken $opener) : void
    {
        $contents = self::atLevel($lines);
        $pieces = [];

        foreach ($contents as $line) {
            $id = spl_object_id($line->source());
            $pieces[$id] = ($pieces[$id] ?? 0) + 1;
        }

        foreach ($contents as $line) {
            $line->isExpanded = self::isExpandedInside($opener)
                && $pieces[spl_object_id($line->source())] === 1;
        }
    }

    /**
     * The lines that, past any closers and commas they start with, are at
     * the level the first one starts at, and not inside a bracket or brace
     * opened since.
     *
     * @param Line[] $lines
     * @return Line[]
     */
    public static function atLevel(array $lines) : array
    {
        $depth = 0;
        $result = [];

        foreach ($lines as $line) {
            $start = null;

            foreach ($line->tokens as $token) {
                if (
                    $start === null
                    && $token->isContent()
                    && $token->openingToken === null
                    && ! $token instanceof ASplittableComma
                ) {
                    $start = $depth;
                }

                $depth += (int) ($token->closingToken !== null);
                $depth -= (int) ($token->openingToken !== null);
            }

            if (($start ?? $depth) === 0) {
                $result[] = $line;
            }
        }

        return $result;
    }

    /**
     * Moves each line by $by levels.
     *
     * @param Line[] $lines
     */
    public static function shiftBy(array $lines, int $by) : void
    {
        foreach ($lines as $line) {
            $line->indent += $by;
        }
    }

    /**
     * Moves the lines by one amount, so that the first line that is not
     * blank lands at $target, but by no less than $floor; without one, the
     * lines move by $floor.
     *
     * @param Line[] $lines
     */
    public static function shiftTo(array $lines, int $target, int $floor) : void
    {
        $anchor = null;

        foreach ($lines as $line) {
            if (! $line->isBlank()) {
                $anchor = $line->indent;
                break;
            }
        }

        $by = $anchor === null ? $floor : max($floor, $target - $anchor);
        self::shiftBy($lines, $by);
    }

    /**
     * Yield (openerLineIndex, tokenIndexInLine, closerLineIndex, opener,
     * closer) for every opener whose closer is findable in $tokenLineMap.
     * Callers decide whether to skip same-line pairs, apply type filters, etc.
     *
     * @param Line[] $lines
     * @param array<int, int> $tokenLineMap
     * @return \Generator<int, array{int, int, int, AToken, AToken}>
     */
    public static function eachOpener(
        array $lines,
        array $tokenLineMap,
        int $fromLine = 0,
    ) : \Generator
    {
        $tail = array_slice($lines, $fromLine, null, true);

        foreach ($tail as $lineIndex => $line) {
            foreach ($line->getTokens() as $tokenIndex => $token) {
                if (! $token->isOpener()) {
                    continue;
                }

                $closer = $token->closingToken;
                $closerLineIndex = $tokenLineMap[$closer->splObjectId()] ?? null;

                if ($closerLineIndex === null) {
                    continue;
                }

                yield [$lineIndex, $tokenIndex, $closerLineIndex, $token, $closer];
            }
        }
    }

    public bool $isExpanded = false;

    /**
     * The split that starts the line an own-line comment broke off its
     * statement, on each later line that its closers bring back to that
     * line's level.
     */
    public ?TSplit $brokenLead = null;

    public bool $forceExpand = false;

    public bool $forcedByComment = false;

    public bool $expandSingletons = false;

    public int $extraParenIndent = 0;

    private ?self $source = null;

    private ?int $length = null;

    private ?int $lengthIndent = null;

    /** @var ?array<int, AToken> */
    private ?array $topLevelTokens = null;

    /** @var ?array<int, int> spl_object_id => token index */
    private ?array $tokenIndex = null;

    /**
     * @param AToken[] $tokens
     */
    public function __construct(
        private array $tokens = [],
        public int $indent = 0,
        public readonly string $indentStr = '    ',
        public readonly int $indentLen = 4,
    ) {
        while ($tokens !== [] && $tokens[0] instanceof TSpace) {
            array_shift($tokens);
        }

        while ($tokens !== [] && end($tokens) instanceof TSpace) {
            array_pop($tokens);
        }

        $this->tokens = array_values($tokens);
    }

    public function addToken(AToken $token) : void
    {
        $this->tokens[] = $token;
        $this->length = null;
        $this->topLevelTokens = null;
        $this->tokenIndex = null;
    }

    /**
     * A line of this line's tokens from $offset, carrying the state that
     * belongs to its fragments and the line they came from. Whether it is
     * expanded depends on where it lands, so the caller says.
     */
    public function slice(
        int $offset,
        ?int $length,
        int $indent,
        bool $isExpanded,
    ) : self
    {
        $line = new self(
            array_slice($this->tokens, $offset, $length),
            $indent,
            $this->indentStr,
            $this->indentLen,
        );

        $line->forceExpand = $this->forceExpand;
        $line->forcedByComment = $this->forcedByComment;
        $line->expandSingletons = $this->expandSingletons;
        $line->isExpanded = $isExpanded;
        $line->source = $this->source();

        return $line;
    }

    /**
     * The assembled line this line was split from, or this line itself.
     */
    public function source() : self
    {
        return $this->source ?? $this;
    }

    public function hasTokens() : bool
    {
        return $this->tokens !== [];
    }

    /**
     * @return AToken[]
     */
    public function getTokens() : array
    {
        return $this->tokens;
    }

    public function continuationIndent() : int
    {
        return $this->isExpanded ? $this->indent : $this->indent + 1;
    }

    /**
     * The indent of a continuation that starts at $pos: inside a bracket
     * whose closer is on a later line, as for the bracket's contents while
     * they are still whole, running to the end of the line this came from.
     */
    public function continuationIndentAt(int $pos) : int
    {
        $opener = null;

        foreach (array_keys($this->splitOpenerClosers()) as $i) {
            if ($i < $pos) {
                $opener = $this->tokens[$i];
            }
        }

        if (
            $opener === null
            || $this->lastContentToken() !== $this->source()->lastContentToken()
        ) {
            return $this->continuationIndent();
        }

        return self::isExpandedInside($opener) ? $this->indent : $this->indent + 1;
    }

    /**
     * Whether a bracket that closes on a later line opens before $pos.
     */
    public function opensBefore(int $pos) : bool
    {
        $first = array_key_first($this->splitOpenerClosers());
        return $first !== null && $first < $pos;
    }

    /**
     * @return array<int, AToken>
     */
    public function getTopLevelTokens() : array
    {
        if ($this->topLevelTokens !== null) {
            return $this->topLevelTokens;
        }

        $tokens = $this->tokens;
        $count = count($tokens);
        $result = [];

        for ($i = 0; $i < $count; $i ++) {
            $token = $tokens[$i];

            if ($token->interpolated) {
                continue;
            }

            if ($token->isOpener()) {
                $closerPos = $this->findTokenIndex($token->closingToken);

                if ($closerPos !== null) {
                    $result[$i] = $token;
                    $result[$closerPos] = $tokens[$closerPos];
                    $i = $closerPos;
                    continue;
                }
            }

            $result[$i] = $token;
        }

        return $this->topLevelTokens = $result;
    }

    public function findTokenIndex(AToken $target) : ?int
    {
        if ($this->tokenIndex === null) {
            $this->tokenIndex = [];

            foreach ($this->tokens as $i => $token) {
                $this->tokenIndex[$token->splObjectId()] = (int) $i;
            }
        }

        return $this->tokenIndex[$target->splObjectId()] ?? null;
    }

    /**
     * Whether the line starts at a split point that continues a statement
     * from an earlier line.
     */
    public function startsWithContinuation() : bool
    {
        $first = $this->tokens[0] ?? null;
        return $first instanceof TSplit && $first->continuation();
    }

    /**
     * Whether the line's code ends with an operator, which continues its
     * statement on a later line.
     */
    public function endsWithOperator() : bool
    {
        $last = $this->lastNonCommentToken();

        return $last instanceof ASplittableOperator
            || $last instanceof AnAssignmentOperator;
    }

    public function isBlank() : bool
    {
        return $this->firstContentToken() instanceof TBlankLine;
    }

    public function firstContentToken() : ?AToken
    {
        foreach ($this->tokens as $token) {
            if ($token->isContent()) {
                return $token;
            }
        }

        return null;
    }

    public function lastContentToken() : ?AToken
    {
        $i = $this->lastContentIndex();
        $token = $this->tokens[$i] ?? null;

        return $token !== null && $token->isContent() ? $token : null;
    }

    /**
     * Whether the line's last code token ends a statement or opens a
     * block, so that a blank line may follow it.
     */
    public function endsStatement() : bool
    {
        $last = $this->lastNonCommentToken();

        return $last?->endsStatement() === true
            || $last instanceof AnOpeningStructure;
    }

    public function lastNonCommentToken() : ?AToken
    {
        for ($i = count($this->tokens) - 1; $i >= 0; $i --) {
            $token = $this->tokens[$i];

            if ($token->isContent() && ! $token->isComment()) {
                return $token;
            }
        }

        return null;
    }

    /**
     * Closers on later lines for openers before the last content token,
     * keyed by opener index.
     *
     * @return array<int, AToken>
     */
    public function splitOpenerClosers() : array
    {
        $closers = [];
        $last = $this->lastContentIndex();

        for ($i = 0; $i < $last; $i ++) {
            $token = $this->tokens[$i];

            if (
                $token->isOpener()
                && $this->findTokenIndex($token->closingToken) === null
            ) {
                $closers[$i] = $token->closingToken;
            }
        }

        return $closers;
    }

    /**
     * The index of the last token whose closer is on a later line, when that
     * token is an opener before the last content token.
     */
    public function lastOpenerIndex() : ?int
    {
        $open = [];

        for ($i = 0; $i < count($this->tokens); $i ++) {
            $token = $this->tokens[$i];

            if ($token->openingToken !== null) {
                unset($open[$token->openingToken->splObjectId()]);
            }

            if ($token->closingToken !== null) {
                $open[$token->splObjectId()] = $i;
            }
        }

        $i = $open === [] ? null : max($open);

        return $i !== null
            && $i < $this->lastContentIndex()
            && $this->tokens[$i]->isOpener()
            ? $i
            : null;
    }

    /**
     * Openers on earlier lines whose closers come after this line's
     * leading closers, keyed by closer id, in line order.
     *
     * @return array<int, AToken>
     */
    public function earlierOpeners() : array
    {
        $opened = [];
        $openers = [];
        $leading = true;

        foreach ($this->tokens as $token) {
            $opener = $token->openingToken;

            if (
                $opener?->isOpener() === true
                && ! isset($opened[$opener->splObjectId()])
            ) {
                if (! $leading) {
                    $openers[$token->splObjectId()] = $opener;
                }

                continue;
            }

            if ($token->isOpener()) {
                $opened[$token->splObjectId()] = true;
            }

            if ($token->isContent()) {
                $leading = false;
            }
        }

        return $openers;
    }

    public function lastContentIndex() : int
    {
        for ($i = count($this->tokens) - 1; $i >= 0; $i --) {
            if ($this->tokens[$i]->isContent()) {
                return $i;
            }
        }

        return 0;
    }

    /**
     * The bracket level of each top-level token: one deeper after each
     * bracket that closes on a later line, one shallower after each closer
     * of a bracket opened on an earlier line.
     *
     * @return array<int, int>
     */
    public function bracketLevels() : array
    {
        $levels = [];
        $level = 0;

        foreach ($this->getTopLevelTokens() as $i => $token) {
            $levels[$i] = $level;
            $level += $this->levelChange($token);
        }

        return $levels;
    }

    /**
     * How the token moves the bracket level of the tokens after it: into a
     * bracket that closes on a later line, or out of one opened on an
     * earlier line.
     */
    private function levelChange(AToken $token) : int
    {
        if (
            $token->isOpener()
            && $this->findTokenIndex($token->closingToken) === null
        ) {
            return 1;
        }

        $opener = $token->openingToken;

        if (
            $opener !== null
            && $opener->isOpener()
            && $this->findTokenIndex($opener) === null
        ) {
            return -1;
        }

        return 0;
    }

    /**
     * Whether the token at $pos ends a chain of links that may split, within
     * the bracket that holds that token.
     */
    public function chainsBefore(int $pos) : bool
    {
        $found = false;

        for ($i = 0; $i < $pos; $i ++) {
            $token = $this->tokens[$i];

            if ($token->isOpener()) {
                $closerPos = $this->findTokenIndex($token->closingToken);

                if ($closerPos !== null && $closerPos < $pos) {
                    $i = $closerPos;
                } else {
                    $found = false;
                }

                continue;
            }

            if ($token instanceof TSplit) {
                $found = $token instanceof TSplitFluent
                    && $token->chainPosition > 0;
            }
        }

        return $found;
    }

    public function hasFluentSplits(int $minCount = 1) : bool
    {
        $count = 0;

        foreach ($this->getTopLevelTokens() as $token) {
            if ($token instanceof TSplitFluent) {
                $count ++;

                if ($count >= $minCount) {
                    return true;
                }
            }
        }

        return false;
    }

    public function hasEchoTag() : bool
    {
        foreach ($this->tokens as $token) {
            if (
                $token instanceof Token\TPhpEchoOpeningTag
                || $token instanceof Token\TPhpEchoOpeningTagContinuation
            ) {
                return true;
            }
        }

        return false;
    }

    public function hasInteriorComment() : bool
    {
        $lastIdx = $this->lastContentIndex();

        foreach ($this->tokens as $i => $token) {
            if (
                $token instanceof AComment
                && $i < $lastIdx
                && ! $this->endsAtClosingTag($i)
                && ! $this->endsBeforeSemicolon($i)
            ) {
                return true;
            }
        }

        return false;
    }

    /**
     * The position just past each line comment among the given tokens of
     * this line that does not end it.
     *
     * @param AToken[] $tokens
     * @return int[]
     */
    public function lineCommentBreaks(array $tokens) : array
    {
        $lastIdx = $this->lastContentIndex();
        $breaks = [];

        foreach ($tokens as $i => $token) {
            if (
                $token instanceof AComment
                && $i < $lastIdx
                && ! $this->endsAtClosingTag((int) $i)
                && (
                    str_starts_with($token->text, '//')
                    || str_starts_with($token->text, '#')
                )
            ) {
                $breaks[] = (int) $i + 1;
            }
        }

        return $breaks;
    }

    /**
     * Whether the block comment at $index is followed by nothing but the
     * semicolon that ends the statement, and comments.
     */
    private function endsBeforeSemicolon(int $index) : bool
    {
        if (! str_starts_with($this->tokens[$index]->text, '/*')) {
            return false;
        }

        foreach (array_slice($this->tokens, $index + 1) as $token) {
            if (
                $token->isContent() && ! $token->isComment() && $token->text !== ';'
            ) {
                return false;
            }
        }

        return true;
    }

    public function endsAtClosingTag(int $index) : bool
    {
        $next = $index + 1;

        while (! $this->tokens[$next]->isContent()) {
            $next ++;
        }

        return $this->tokens[$next] instanceof Token\TPhpClosingTag
            || $this->tokens[$next] instanceof Token\TPhpClosingTagContinuation;
    }

    /**
     * Whether the line may break before the token at $pos: not between two
     * tokens of a source line that an annotation scopes.
     */
    public function mayBreakAt(int $pos) : bool
    {
        $count = count($this->tokens);
        $after = $pos;

        while ($after < $count && $this->tokens[$after]->line < 1) {
            $after ++;
        }

        if ($after === $count || ! $this->tokens[$after]->pinned) {
            return true;
        }

        $before = $pos - 1;

        while ($before >= 0 && $this->tokens[$before]->line < 1) {
            $before --;
        }

        return $before < 0
            || $this->tokens[$before]->lastLine() !== $this->tokens[$after]->line;
    }

    public function contentTokenCount() : int
    {
        $count = 0;

        foreach ($this->tokens as $token) {
            if ($token->isContent()) {
                $count ++;
            }
        }

        return $count;
    }

    private function lastTopLevelContentIndex(int $before = PHP_INT_MAX) : int
    {
        $topLevel = $this->getTopLevelTokens();
        $keys = array_keys($topLevel);

        for ($i = count($keys) - 1; $i >= 0; $i --) {
            if ($keys[$i] < $before && $topLevel[$keys[$i]]->isContent()) {
                return $keys[$i];
            }
        }

        return $keys[0] ?? 0;
    }

    public function render() : string
    {
        if ($this->isBlank()) {
            return '';
        }

        $indent = str_repeat($this->indentStr, $this->indent);
        $parts = [];
        $skipLeading = true;

        foreach ($this->tokens as $token) {
            if ($skipLeading && ($token->text === '' || $token instanceof TSpace)) {
                continue;
            }

            $skipLeading = false;
            $parts[] = $token->render($this);
        }

        return $indent . implode('', $parts);
    }

    public function length() : int
    {
        if ($this->length !== null && $this->lengthIndent === $this->indent) {
            return $this->length;
        }

        $this->lengthIndent = $this->indent;

        if ($this->isBlank()) {
            return $this->length = 0;
        }

        $column = $this->indent * $this->indentLen;
        $skipLeading = true;

        foreach ($this->tokens as $token) {
            if ($skipLeading && ($token->text === '' || $token instanceof TSpace)) {
                continue;
            }

            $skipLeading = false;

            if (
                $token instanceof TInlineHtml
                || $token instanceof Token\TPhpClosingTag
                || $token instanceof Token\TPhpClosingTagContinuation
                || $token instanceof Token\TPhpOpeningTagContinuation
            ) {
                // advance column to position after last newline in HTML or a tag
                $lastNewline = strrpos($token->text, "\n");

                if ($lastNewline !== false) {
                    $column = strlen($token->text) - $lastNewline - 1;
                } else {
                    $column += strlen($token->text);
                }
            } else {
                $column += $token->width($this);
            }
        }

        return $this->length = $column;
    }

    public function findTopLevelComma() : ?int
    {
        $commas = $this->findTopLevelCommas();
        return $commas !== [] ? $commas[0] : null;
    }

    /**
     * @return int[]
     */
    public function findTopLevelCommas() : array
    {
        $topLevel = $this->getTopLevelTokens();
        $lastIndex = $this->lastTopLevelContentIndex();
        $result = [];

        $beforeComment = ($topLevel[$lastIndex] ?? null) instanceof AComment
            ? $this->lastTopLevelContentIndex($lastIndex)
            : null;

        foreach ($topLevel as $i => $token) {
            if ($token instanceof ASplittableComma && $i !== $lastIndex) {
                // For actual commas (not semicolons), skip if the only remaining
                // content after the comma is an inline comment
                if ($token->text === ',' && $i === $beforeComment) {
                    continue;
                }

                $result[] = $i;
            }
        }

        return $result;
    }

    /**
     * Yield (openerPos, closerPos, opener) for each expandable top-level pair.
     *
     * Expandable means: the closer is findable within this line AND the pair
     * spans >1 token (unless expandSingletons is set, which admits singletons too).
     *
     * @return \Generator<int, array{int, int, AToken}>
     */
    private function topLevelPairs() : \Generator
    {
        $tokens = $this->tokens;
        $count = count($tokens);

        for ($i = 0; $i < $count; $i ++) {
            $token = $tokens[$i];

            if (! $token->isOpener()) {
                continue;
            }

            $closerPos = $this->findTokenIndex($token->closingToken);

            if (
                $closerPos === null
                || (! $this->expandSingletons && $closerPos - $i <= 1)
            ) {
                continue;
            }

            yield [$i, $closerPos, $token];
            $i = $closerPos;
        }
    }

    /**
     * @return array<int, int> extra split priority, keyed by token index
     */
    private function deferredOffsets() : array
    {
        $offsets = [];

        foreach ($this->tokens as $i => $token) {
            if (
                ! $token instanceof ADeferredGroupOpener
                || $token->closingToken === null
            ) {
                continue;
            }

            $closerPos = $this->findTokenIndex($token->closingToken) ?? $i;

            for ($j = $i + 1; $j < $closerPos; $j ++) {
                $offsets[$j] = ($offsets[$j] ?? 0) + ASplittable::DEFERRED;
            }
        }

        return $offsets;
    }

    /**
     * The brackets the line may expand, by priority: not an element access
     * whose key cannot split, which would only move the key onto a line of
     * its own.
     *
     * @return array<int, array{int, int}>
     */
    public function collectExpansionPairs() : array
    {
        $result = [];
        $deferred = $this->deferredOffsets();

        foreach ($this->topLevelPairs() as [$openerPos, $closerPos, $opener]) {
            $first = $this->tokens[$openerPos + 1];

            if (
                $first instanceof Token\TFirstClassCallableEllipsis
                || (
                    $opener instanceof Token\TArrayElementOpeningBracket
                    && ! $this->canSplitBetween($openerPos, $closerPos)
                )
            ) {
                continue;
            }

            $priority = ($opener->expandPriority() ?? ASplittable::OTHER_PAREN)
                + ($deferred[$openerPos] ?? 0);

            $result[$priority] ??= [$openerPos, $closerPos];
        }

        return $result;
    }

    /**
     * Whether the line has any split or bracket to expand.
     */
    public function canSplit() : bool
    {
        return $this->collectSplitGroups() !== []
            || $this->collectExpansionPairs() !== [];
    }

    /**
     * Whether the tokens between two positions could split on a line of
     * their own.
     */
    private function canSplitBetween(int $openerPos, int $closerPos) : bool
    {
        $length = $closerPos - $openerPos - 1;

        return $this->slice($openerPos + 1, $length, $this->indent, false)
            ->canSplit();
    }

    /**
     * @return list<array{priority: int, positions: int[], continuation: bool}>
     */
    public function collectSplitGroups() : array
    {
        $tokens = $this->tokens;

        /** @var array<int, array{priority: int, positions: int[], continuation: bool}> $groups */
        $groups = [];
        $splits = [];
        $levels = $this->bracketLevels();
        $depth = PHP_INT_MAX;
        $last = array_key_last($tokens);
        $deferred = $this->deferredOffsets();

        foreach ($this->getTopLevelTokens() as $i => $token) {
            if (
                $i > 0
                && $token instanceof TSplit
                && ! ($token instanceof TSplitFluent && $token->chainPosition === 0)
            ) {
                $splits[$i] = $token;
            }
        }

        $level = PHP_INT_MAX;

        foreach ($splits as $i => $token) {
            if ($i !== $last) {
                $level = min($level, $levels[$i]);
            }
        }

        foreach ($splits as $i => $token) {
            if ($i !== $last && $levels[$i] === $level) {
                $depth = min($depth, $token->depth);
            }
        }

        foreach ($splits as $i => $token) {
            if ($levels[$i] > $level || $token->depth > $depth) {
                continue;
            }

            $order = $token->splitPriority() + ($deferred[$i] ?? 0);

            $groups[$order] ??= [
                'priority' => $order,
                'positions' => [],
                'continuation' => $token->continuation(),
            ];

            $groups[$order]['positions'][] = $i;
        }

        ksort($groups);

        return array_values($groups);
    }
}
