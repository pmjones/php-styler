<?php
declare(strict_types=1);

namespace PhpStyler\Rule\TokenRule;

use PhpStyler\Token\AToken;
use PhpStyler\Token\TArgsOpeningParen;
use PhpStyler\Token\TArrayClosingBracket;
use PhpStyler\Token\TArrayOpeningBracket;
use PhpStyler\Token\TList;

class ConvertToShortListSyntax extends ATokenRule
{
    /** @var list<array{?AToken, TArrayOpeningBracket}> */
    private array $closerStack = [];

    private bool $pendingList = false;

    /**
     * @param AToken[] $tokens
     * @return AToken[]
     */
    public function apply(array $tokens) : array
    {
        $this->closerStack = [];
        $this->pendingList = false;
        $result = [];

        foreach ($tokens as $token) {
            if ($token instanceof TList) {
                $this->pendingList = true;
                continue;
            }

            if ($this->pendingList && $token instanceof TArgsOpeningParen) {
                $this->pendingList = false;
                $bracket = new TArrayOpeningBracket(ord('['), '[');
                $this->closerStack[] = [$token->closingToken, $bracket];
                $result[] = $bracket;
                continue;
            }

            $pending = end($this->closerStack);

            if ($pending !== false && $token === $pending[0]) {
                array_pop($this->closerStack);
                $bracket = new TArrayClosingBracket(ord(']'), ']');
                AToken::pair($pending[1], $bracket);
                $result[] = $bracket;
                continue;
            }

            $this->pendingList = false;
            $result[] = $token;
        }

        return $result;
    }
}
