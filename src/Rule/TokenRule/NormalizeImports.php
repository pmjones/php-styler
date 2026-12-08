<?php
declare(strict_types=1);

namespace PhpStyler\Rule\TokenRule;

use PhpStyler\Source;
use PhpStyler\Token\ADocblock;
use PhpStyler\Token\ALineBreaking;
use PhpStyler\Token\APhpClosingTag;
use PhpStyler\Token\AToken;
use PhpStyler\Token\AUseGroupCloser;
use PhpStyler\Token\AUseGroupOpener;
use PhpStyler\Token\TBlankLine;
use PhpStyler\Token\TConstName;
use PhpStyler\Token\TFullyQualifiedName;
use PhpStyler\Token\TFunctionCallName;
use PhpStyler\Token\TFunctionCallQualified;
use PhpStyler\Token\TFunctionName;
use PhpStyler\Token\TLineBreak;
use PhpStyler\Token\TNamespaceSeparator;
use PhpStyler\Token\TQualifiedName;
use PhpStyler\Token\TSpace;
use PhpStyler\Token\TSplit;
use PhpStyler\Token\TUnknownString;
use PhpStyler\Token\TUnqualifiedName;
use PhpStyler\Token\TUse;
use PhpStyler\Token\TUseAlias;
use PhpStyler\Token\TUseAs;
use PhpStyler\Token\TUseComma;
use PhpStyler\Token\TUseConst;
use PhpStyler\Token\TUseEndSemicolon;
use PhpStyler\Token\TUseFunction;
use PhpStyler\Token\TUseGroupComma;

class NormalizeImports extends ATokenRule
{
    /**
     * @param AToken[] $tokens
     * @return AToken[]
     */
    public function apply(array $tokens) : array
    {
        $count = count($tokens);
        $result = [];
        $i = 0;

        while ($i < $count) {
            $token = $tokens[$i];

            if (! $this->isUseKeyword($token)) {
                $result[] = $token;
                $i ++;
                continue;
            }

            [$block, $nextI] = $this->collectBlock($tokens, $i, $count);

            // malformed stream: collector refused to consume past $i
            if ($block === []) {
                $result[] = $token;
                $i ++;
                continue;
            }

            $i = $nextI;
            $remainingTokens = array_slice($tokens, $i);
            $usedNames = $this->collectUsedNames($remainingTokens);
            $this->emitBlock($block, $usedNames, $tokens[$i] ?? null, $result);
        }

        return $result;
    }

    /**
     * Collect a contiguous block of use statements starting at $startIdx.
     * Returns [block, newOffset]. If the stream is malformed (a use
     * statement that never terminates, or contains a token that can't
     * appear inside a use), returns [[], $startIdx] so the caller can
     * pass the use keyword through as-is without swallowing downstream
     * tokens.
     *
     * @param AToken[] $tokens
     * @return array{0: AToken[][], 1: int}
     */
    private function collectBlock(array $tokens, int $startIdx, int $count) : array
    {
        $block = [];
        $currentStatement = [$tokens[$startIdx]];
        $i = $startIdx + 1;

        while ($i < $count) {
            $token = $tokens[$i];

            if ($token instanceof TUseEndSemicolon) {
                $currentStatement[] = $token;
                $i ++;

                // a comment on the statement's line stays with the statement
                $j = $i;

                while ($j < $count && $tokens[$j] instanceof TSpace) {
                    $j ++;
                }

                if ($j < $count && $tokens[$j]->isComment()) {
                    array_push(
                        $currentStatement,
                        ...array_slice($tokens, $i, $j - $i + 1),
                    );

                    $i = $j + 1;
                }

                $block[] = $currentStatement;
                $currentStatement = [];

                // consume separator tokens between statements
                while ($i < $count && $this->isSeparator($tokens[$i])) {
                    $i ++;
                }

                // continue block if next token is another use statement
                if ($i < $count && $this->isUseKeyword($tokens[$i])) {
                    $currentStatement = [$tokens[$i]];
                    $i ++;
                    continue;
                }

                break;
            }

            if ($token instanceof APhpClosingTag && $token->statementEnd !== null) {
                while (
                    end($currentStatement) instanceof TSpace
                    || end($currentStatement) instanceof ALineBreaking
                ) {
                    array_pop($currentStatement);
                }

                $currentStatement[] = $token->statementEnd;
                $block[] = $currentStatement;
                $currentStatement = [];
                break;
            }

            if (! $this->isUseStatementContent($token)) {
                return [[], $startIdx];
            }

            $currentStatement[] = $token;
            $i ++;
        }

        // @codeCoverageIgnoreStart
        // defensive: valid PHP always terminates import statements with `;`
        if ($currentStatement !== []) {
            return [[], $startIdx];
        }

        // @codeCoverageIgnoreEnd

        return [$block, $i];
    }

    /**
     * With no code left between an opening tag and a closing tag, the
     * whitespace after the opening tag becomes a space, as the parser makes
     * it.
     *
     * @param AToken[] $result
     */
    private function joinTags(array &$result) : void
    {
        $last = count($result) - 1;

        if ($result[$last - 1]->is(T_OPEN_TAG)) {
            $result[$last] = new TSpace(AToken::SYNTHETIC, ' ');
        }
    }

    /**
     * @param AToken[] $remainingTokens
     * @return array<string, true>
     */
    private function collectUsedNames(array $remainingTokens) : array
    {
        $usedNames = [];

        foreach ($remainingTokens as $token) {
            if (
                $token instanceof TUnqualifiedName
                || $token instanceof TFunctionCallName
                || $token instanceof TConstName
                || $token instanceof TUnknownString
            ) {
                $usedNames[strtolower($token->text)] = true;
            }

            if (
                $token instanceof TQualifiedName
                || $token instanceof TFunctionCallQualified
            ) {
                $parts = explode('\\', $token->text);
                $usedNames[strtolower($parts[0])] = true;
            }

            if ($token instanceof ADocblock) {
                $this->extractDocblockNames($token->getDocblock(), $usedNames);
            }
        }

        return $usedNames;
    }

    /**
     * Filter, sort, and emit a use-statement block.
     *
     * @param AToken[][] $block
     * @param array<string, true> $usedNames
     * @param AToken[] $result
     */
    private function emitBlock(
        array $block,
        array $usedNames,
        ?AToken $next,
        array &$result,
    ) : void
    {
        $comments = [];
        $statements = $this->filterAndClassify($block, $usedNames, $comments);

        foreach ($comments as $comment) {
            $class = Source::lineBreakCommentClass($comment, false);
            $result[] = new $class($comment->id, $comment->text);
            $result[] = new TLineBreak(AToken::SYNTHETIC, '');
        }

        if ($statements === []) {
            if ($comments !== [] || $next?->style?->blankLineBefore === true) {
                TBlankLine::appendTo($result);
            } elseif ($next instanceof APhpClosingTag) {
                $this->joinTags($result);
            }

            return;
        }

        usort(
            $statements,
            fn (array $a, array $b) : int
                => $a['kind'] <=> $b['kind']
                    ?: strcasecmp($this->sortKey($a), $this->sortKey($b)),
        );

        $prevKind = null;

        foreach ($statements as $idx => $statement) {
            if ($idx > 0) {
                $result[] = new TLineBreak(AToken::SYNTHETIC, '');

                if ($statement['kind'] !== $prevKind) {
                    TBlankLine::appendTo($result);
                }
            }

            foreach ($statement['tokens'] as $token) {
                $result[] = $token;
            }

            $prevKind = $statement['kind'];
        }

        // blank line after last import
        $result[] = new TLineBreak(AToken::SYNTHETIC, '');
        TBlankLine::appendTo($result);
    }

    /**
     * Filter out unused imports and classify each by kind. Comments in
     * unused imports are kept in $comments.
     *
     * @param AToken[][] $block
     * @param array<string, true> $usedNames
     * @param AToken[] $comments
     * @return list<array{kind: int, tokens: AToken[]}>
     */
    private function filterAndClassify(
        array $block,
        array $usedNames,
        array &$comments,
    ) : array
    {
        $statements = [];

        foreach ($block as $statementTokens) {
            $isUsed = false;

            foreach ($this->effectiveNames($statementTokens) as $name) {
                $isUsed = $isUsed || isset($usedNames[strtolower($name)]);
            }

            if (! $isUsed) {
                foreach ($statementTokens as $token) {
                    if ($token->isComment()) {
                        $comments[] = $token;
                    }
                }

                continue;
            }

            $statements[] = [
                'kind' => $this->statementKind($statementTokens),
                'tokens' => $statementTokens,
            ];
        }

        return $statements;
    }

    /**
     * Get the names that should be checked against usedNames for an import,
     * one for each import in the statement.
     *
     * @param AToken[] $statementTokens
     * @return string[]
     */
    private function effectiveNames(array $statementTokens) : array
    {
        $names = [];
        $localName = null;
        $aliasName = null;

        foreach ($statementTokens as $token) {
            if ($token instanceof TUseComma || $token instanceof TUseGroupComma) {
                $names[] = $aliasName ?? $localName;
                $localName = null;
                $aliasName = null;
            }

            if ($token instanceof TUseAlias) {
                $aliasName = $token->text;
            }

            if (
                $token instanceof TQualifiedName
                || $token instanceof TUnqualifiedName
                || $token instanceof TFunctionName
                || $token instanceof TConstName
            ) {
                $parts = explode('\\', $token->text);
                $localName = end($parts);
            }
        }

        $names[] = $aliasName ?? $localName;

        return array_filter($names, fn (?string $name) : bool => $name !== null);
    }

    private function isUseKeyword(AToken $token) : bool
    {
        return $token instanceof TUse
            || $token instanceof TUseConst
            || $token instanceof TUseFunction;
    }

    private function isSeparator(AToken $token) : bool
    {
        return $token instanceof ALineBreaking || $token instanceof TSpace;
    }

    /**
     * Tokens that can legitimately appear inside a use statement.
     * Used as a guardrail: if collectBlock encounters anything outside
     * this set before finding a TUseEndSemicolon, the stream is
     * malformed and the collector rolls back to avoid eating code.
     */
    private function isUseStatementContent(AToken $token) : bool
    {
        return $token instanceof TUse
            || $token instanceof TUseConst
            || $token instanceof TUseFunction
            || $token instanceof TUseAs
            || $token instanceof TUseAlias
            || $token instanceof TUseComma
            || $token instanceof TUseGroupComma
            || $token instanceof TSplit
            || $token instanceof AUseGroupOpener
            || $token instanceof AUseGroupCloser
            || $token instanceof TNamespaceSeparator
            || $token instanceof TQualifiedName
            || $token instanceof TUnqualifiedName
            || $token instanceof TFullyQualifiedName
            || $token instanceof TConstName
            || $token instanceof TFunctionName
            || $token instanceof TSpace
            || $token instanceof ALineBreaking
            || $token->isComment();
    }

    /**
     * @param AToken[] $statement
     */
    private function statementKind(array $statement) : int
    {
        foreach ($statement as $token) {
            if ($token instanceof TUseConst) {
                return 1;
            }

            if ($token instanceof TUseFunction) {
                return 2;
            }
        }

        return 0; // classlike
    }

    /**
     * @param array{kind: int, tokens: AToken[]} $statement
     */
    private function sortKey(array $statement) : string
    {
        foreach ($statement['tokens'] as $token) {
            if (
                $token instanceof TQualifiedName
                || $token instanceof TUnqualifiedName
            ) {
                return strtolower($token->text);
            }
        }

        // @codeCoverageIgnoreStart
        // defensive: every valid import statement contains a name token
        return '';
        // @codeCoverageIgnoreEnd
    }

    /**
     * @param array<string, true> $usedNames
     */
    private function extractDocblockNames(
        \PhpStyler\Docblock $docblock,
        array &$usedNames,
    ) : void
    {
        foreach ($docblock->tags as $tag) {
            $segments = preg_split('/[\s|&<>(),{}\[\]]/', $tag->body);

            // @codeCoverageIgnoreStart
            // defensive: the regex above is well-formed, so preg_split
            // does not return false in practice
            if ($segments === false) {
                continue;
            }

            // @codeCoverageIgnoreEnd

            foreach ($segments as $segment) {
                $segment = ltrim($segment, '?');
                $segment = rtrim($segment, '.');

                if ($segment !== '' && $segment[0] !== '$') {
                    $usedNames[strtolower($segment)] = true;
                }
            }
        }
    }
}
