<?php
declare(strict_types=1);

namespace PhpStyler\Rule\TokenRule;

use PhpStyler\Token\AToken;
use PhpStyler\Token\TAssignConst;
use PhpStyler\Token\TConstComma;
use PhpStyler\Token\TConstEndSemicolon;
use PhpStyler\Token\TNamespaceConstEndSemicolon;

class ExpandConstDeclarations extends ADeclarationExpander
{
    protected function isComma(AToken $token) : bool
    {
        return $token instanceof TConstComma;
    }

    /**
     * @param AToken[] $statement
     */
    protected function findName(array $statement) : int
    {
        $name = 0;

        foreach ($statement as $j => $token) {
            if ($token instanceof TAssignConst) {
                break;
            }

            if (! $token->isIgnorable()) {
                $name = $j;
            }
        }

        return $name;
    }

    protected function isEnd(AToken $token) : bool
    {
        return $token instanceof TConstEndSemicolon
            || $token instanceof TNamespaceConstEndSemicolon;
    }
}
