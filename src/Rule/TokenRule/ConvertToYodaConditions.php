<?php
declare(strict_types=1);

namespace PhpStyler\Rule\TokenRule;

use PhpStyler\Token\AComparisonOperator;
use PhpStyler\Token\ALiteral;
use PhpStyler\Token\AToken;
use PhpStyler\Token\TSpace;
use PhpStyler\Token\TVariable;

class ConvertToYodaConditions extends AYodaConverter
{
    /**
     * @param AToken[] $tokens
     * @return AToken[]
     */
    public function apply(array $tokens) : array
    {
        /** @var AToken[] $result */
        $result = [];
        $count = count($tokens);

        for ($i = 0; $i < $count; $i ++) {
            $token = $tokens[$i];

            if (! ($token instanceof AComparisonOperator)) {
                $result[] = $token;
                continue;
            }

            $literalIdx = $this->findLiteralAfter($tokens, $i + 1, $count);
            $variableIdx = $this->findVariableBefore($result);

            if (
                $literalIdx === null
                || $variableIdx === null
                || ! $this->endsOperand($tokens, $literalIdx, $count)
                || ! $this->startsOperand($result, $variableIdx)
            ) {
                $result[] = $token;
                continue;
            }

            $literal = $tokens[$literalIdx];
            $variable = $result[$variableIdx];
            $before = $this->keptBetween(array_slice($result, $variableIdx + 1));

            $after = $this->keptAfter(
                array_slice($tokens, $i + 1, $literalIdx - $i - 1),
            );

            array_splice($result, $variableIdx);

            $result[] = $literal;
            $result[] = new TSpace(AToken::SYNTHETIC, ' ');
            array_push($result, ...$before);
            $result[] = $token;
            $result[] = new TSpace(AToken::SYNTHETIC, ' ');
            array_push($result, ...$after);
            $result[] = $variable;

            $i = $literalIdx;
        }

        return $result;
    }

    /**
     * @param AToken[] $tokens
     */
    private function findLiteralAfter(array $tokens, int $from, int $count) : ?int
    {
        $idx = $this->findNextContent($tokens, $from, $count);

        if ($idx !== null && $tokens[$idx] instanceof ALiteral) {
            return $idx;
        }

        return null;
    }

    /**
     * @param AToken[] $result
     */
    private function findVariableBefore(array $result) : ?int
    {
        $idx = $this->findPrevContent($result);

        if ($idx === null || ! ($result[$idx] instanceof TVariable)) {
            return null;
        }

        return $idx;
    }
}
