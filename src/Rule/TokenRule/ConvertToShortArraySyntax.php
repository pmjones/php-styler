<?php
declare(strict_types=1);

namespace PhpStyler\Rule\TokenRule;

use PhpStyler\Token\AToken;
use PhpStyler\Token\TArrayClosingBracket;
use PhpStyler\Token\TArrayConstruct;
use PhpStyler\Token\TArrayConstructClosingParen;
use PhpStyler\Token\TArrayConstructOpeningParen;
use PhpStyler\Token\TArrayOpeningBracket;

class ConvertToShortArraySyntax extends ATokenRule
{
    /**
     * @param AToken[] $tokens
     * @return AToken[]
     */
    public function apply(array $tokens) : array
    {
        $result = [];
        $openers = [];

        foreach ($tokens as $token) {
            if ($token instanceof TArrayConstruct) {
                continue;
            }

            if ($token instanceof TArrayConstructOpeningParen) {
                $new = new TArrayOpeningBracket(ord('['), '[');
                $openers[$token->splObjectId()] = $new;
                $result[] = $new;
                continue;
            }

            if ($token instanceof TArrayConstructClosingParen) {
                $new = new TArrayClosingBracket(ord(']'), ']');
                $id = $token->openingToken?->splObjectId() ?? -1;

                if (isset($openers[$id])) {
                    AToken::pair($openers[$id], $new);
                }

                $result[] = $new;
                continue;
            }

            $result[] = $token;
        }

        return $result;
    }
}
