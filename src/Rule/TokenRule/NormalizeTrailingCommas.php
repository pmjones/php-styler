<?php
declare(strict_types=1);

namespace PhpStyler\Rule\TokenRule;

use PhpStyler\Token\ACommaListOpener;
use PhpStyler\Token\ASplittableComma;
use PhpStyler\Token\AToken;

/**
 * Ends each comma list with a trailing comma that renders only when the
 * list's closer ends up on a later line.
 */
class NormalizeTrailingCommas extends ATokenRule
{
    /**
     * @param AToken[] $tokens
     * @return AToken[]
     */
    public function apply(array $tokens) : array
    {
        $result = [];

        foreach ($tokens as $token) {
            $opener = $token->openingToken;

            if ($opener instanceof ACommaListOpener) {
                $this->endList($result, $opener, $token);
            }

            $result[] = $token;
        }

        return $result;
    }

    /**
     * @param AToken[] $result
     */
    private function endList(
        array &$result,
        ACommaListOpener $opener,
        AToken $closer,
    ) : void
    {
        $last = $this->findPrevItem($result, count($result) - 1);
        $token = $result[$last] ?? $opener;

        if ($token === $opener) {
            return;
        }

        if ($token instanceof ASplittableComma) {
            $prev = $result[$this->findPrevItem($result, $last - 1)] ?? $opener;

            if ($prev !== $opener && ! $prev instanceof ASplittableComma) {
                $token->listCloser = $closer;
            }

            return;
        }

        $comma = new ($opener->commaClass())(ord(','), ',');
        $comma->listCloser = $closer;
        array_splice($result, $last + 1, 0, [$comma, $comma->newSplit()]);
    }

    /**
     * @param AToken[] $result
     */
    private function findPrevItem(array $result, int $last) : int
    {
        while (
            $last >= 0
            && ($result[$last]->isIgnorable() || $result[$last]->isComment())
        ) {
            $last --;
        }

        return $last;
    }
}
