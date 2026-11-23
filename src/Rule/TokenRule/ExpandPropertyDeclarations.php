<?php
declare(strict_types=1);

namespace PhpStyler\Rule\TokenRule;

use PhpStyler\Token\AToken;
use PhpStyler\Token\TLineBreak;
use PhpStyler\Token\TPropertyComma;
use PhpStyler\Token\TPropertyEndSemicolon;
use PhpStyler\Token\TVariable;

class ExpandPropertyDeclarations extends ADeclarationExpander
{
    protected function isComma(AToken $token) : bool
    {
        return $token instanceof TPropertyComma;
    }

    /**
     * @param AToken[] $statement
     */
    protected function findName(array $statement) : int
    {
        $name = 0;
        $count = count($statement);

        while ($name < $count && ! $statement[$name] instanceof TVariable) {
            $name ++;
        }

        return $name;
    }

    /**
     * @param AToken[] $result
     * @param AToken[] $tokens
     */
    protected function emitSplit(
        array &$result,
        array $tokens,
        int $i,
        int $count,
    ) : void
    {
        $result[] = new TPropertyEndSemicolon(AToken::SYNTHETIC, ';');
        $result[] = new TLineBreak(AToken::SYNTHETIC, '');
    }
}
