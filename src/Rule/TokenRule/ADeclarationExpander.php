<?php
declare(strict_types=1);

namespace PhpStyler\Rule\TokenRule;

use PhpStyler\Token\AComment;
use PhpStyler\Token\ADocblock;
use PhpStyler\Token\ALineBreaking;
use PhpStyler\Token\AToken;
use PhpStyler\Token\TSpace;
use PhpStyler\Token\TSplit;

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

            $head = $this->collectHead($result);
            $this->emitSplit($result, $tokens, $i, $count);

            foreach ($this->cloneTokens($head) as $clone) {
                $result[] = $clone;
            }

            // skip TSpace/TSplit after the comma to avoid double spacing
            while (
                $i + 1 < $count
                && (
                    $tokens[$i + 1] instanceof TSpace
                    || $tokens[$i + 1] instanceof TSplit
                )
            ) {
                $i ++;
            }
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

    /**
     * Emit the semicolon and line break that end the split declaration.
     *
     * @param AToken[] $result
     * @param AToken[] $tokens
     */
    abstract protected function emitSplit(
        array &$result,
        array $tokens,
        int $i,
        int $count,
    ) : void;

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
        $bounds = [';', '{', '}'];

        while ($start > 0 && ! in_array($result[$start - 1]->text, $bounds, true)) {
            $start --;
        }

        $statement = array_slice($result, $start);

        while ($statement !== [] && $statement[0]->isIgnorable()) {
            array_shift($statement);
        }

        $head = [];
        $length = $this->findName($statement);

        foreach (array_slice($statement, 0, $length) as $token) {
            if ($token instanceof AComment || $token instanceof ADocblock) {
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
