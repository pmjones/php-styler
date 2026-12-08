<?php
declare(strict_types=1);

namespace PhpStyler\Rule\TokenRule;

use PhpStyler\Token\ALineBreaking;
use PhpStyler\Token\APhpClosingTag;
use PhpStyler\Token\AToken;
use PhpStyler\Token\TBlankLine;
use PhpStyler\Token\TLineBreak;
use PhpStyler\Token\TSpace;

abstract class ADeclarationExpander extends ATokenRule
{
    /**
     * @param AToken[] $tokens
     * @return AToken[]
     */
    public function apply(array $tokens) : array
    {
        $result = [];
        $count = count($tokens);

        for ($i = 0; $i < $count; $i ++) {
            $token = $tokens[$i];

            if (! $this->isComma($token)) {
                $result[] = $token;
                continue;
            }

            $end = $this->findEnd($tokens, $i, $count);

            // @codeCoverageIgnoreStart
            // defensive: the parser ends every declaration with its semicolon
            if ($end === null) {
                $result[] = $token;
                continue;
            }

            // @codeCoverageIgnoreEnd

            $head = $this->collectHead($result);
            [$trailing, $leading, $next] = $this->commentsAfter($tokens, $i + 1);
            $this->emitEnd($result, $end, $trailing);

            foreach ($leading as $token) {
                $result[] = $token;
            }

            foreach ($this->cloneTokens($head) as $clone) {
                $result[] = $clone;
            }

            $i = $next - 1;
        }

        return $result;
    }

    abstract protected function isComma(AToken $token) : bool;

    /**
     * The index of the first declared name in a declaration's tokens.
     *
     * @param AToken[] $statement
     */
    abstract protected function findName(array $statement) : int;

    abstract protected function isEnd(AToken $token) : bool;

    /**
     * @param AToken[] $tokens
     */
    private function findEnd(array $tokens, int $i, int $count) : ?AToken
    {
        for ($j = $i + 1; $j < $count; $j ++) {
            $end = $tokens[$j];

            if ($end instanceof APhpClosingTag) {
                $end = $end->statementEnd;
            }

            if ($end !== null && $this->isEnd($end)) {
                return $end;
            }
        }

        // @codeCoverageIgnoreStart
        return null;
        // @codeCoverageIgnoreEnd
    }

    /**
     * The comments between a comma and the next declared name: those on the
     * comma's line, which end the declaration before the comma, and those
     * on lines of their own, each with a line break, which lead the next
     * declaration; and the index of the next declared name.
     *
     * @param AToken[] $tokens
     * @return array{AToken[], AToken[], int}
     */
    private function commentsAfter(array $tokens, int $i) : array
    {
        $trailing = [];
        $leading = [];
        $ownLine = false;

        for (; isset($tokens[$i]); $i ++) {
            $token = $tokens[$i];

            if ($token->isComment() && $ownLine) {
                $leading[] = $token;
                $leading[] = new TLineBreak(AToken::SYNTHETIC, '');
            } elseif ($token->isComment()) {
                $trailing[] = $token;
            } elseif ($token instanceof ALineBreaking) {
                $ownLine = true;
            } elseif (! $token instanceof TSpace) {
                break;
            }
        }

        return [$trailing, $leading, $i];
    }

    /**
     * Emit a copy of the declaration's end semicolon to end the split
     * declaration, with the comments that trail it and the line breaks its
     * style puts after it.
     *
     * @param AToken[] $result
     * @param AToken[] $trailing
     */
    private function emitEnd(array &$result, AToken $end, array $trailing) : void
    {
        $result[] = clone $end;

        foreach ($trailing as $comment) {
            $result[] = new TSpace(AToken::SYNTHETIC, ' ');
            $result[] = $comment;
        }

        $result[] = new TLineBreak(AToken::SYNTHETIC, '');

        if ($end->style?->blankLineAfter === true) {
            TBlankLine::appendTo($result);
        }
    }

    /**
     * The tokens that open the declaration the comma is in, up to its
     * first name: attributes, modifiers, keyword, and type, but not
     * comments, since a docblock belongs to the first declaration only.
     *
     * @param AToken[] $result
     * @return AToken[]
     */
    private function collectHead(array $result) : array
    {
        $start = count($result);

        while (
            $start > 0
            && ! $result[$start - 1]->endsStatement()
            && $result[$start - 1]->text !== '{'
        ) {
            $start --;
        }

        $statement = array_slice($result, $start);

        while ($statement !== [] && $statement[0]->isIgnorable()) {
            array_shift($statement);
        }

        $head = [];
        $length = $this->findName($statement);

        foreach (array_slice($statement, 0, $length) as $token) {
            if ($token->isComment()) {
                while (
                    end($head) instanceof TSpace
                    || end($head) instanceof ALineBreaking
                ) {
                    array_pop($head);
                }

                continue;
            }

            $head[] = $token;
        }

        if (end($head) instanceof ALineBreaking) {
            array_pop($head);
            $head[] = new TSpace(AToken::SYNTHETIC, ' ');
        }

        return $head;
    }

    /**
     * @param AToken[] $tokens
     * @return AToken[]
     */
    private function cloneTokens(array $tokens) : array
    {
        $clones = [];

        foreach ($tokens as $token) {
            $clones[$token->splObjectId()] = clone $token;
        }

        foreach ($tokens as $token) {
            $closer = $token->closingToken;

            if ($closer !== null && isset($clones[$closer->splObjectId()])) {
                AToken::pair(
                    $clones[$token->splObjectId()],
                    $clones[$closer->splObjectId()],
                );
            }
        }

        return array_values($clones);
    }
}
