<?php
declare(strict_types=1);

namespace PhpStyler\Rule\TokenRule;

use PhpStyler\Token\AToken;
use PhpStyler\Token\TAssignConst;
use PhpStyler\Token\TConstComma;
use PhpStyler\Token\TConstEndSemicolon;
use PhpStyler\Token\TLineBreak;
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
        // determine semicolon class by scanning forward
        $semicolonClass = TConstEndSemicolon::class;

        for ($j = $i + 1; $j < $count; $j ++) {
            if ($tokens[$j] instanceof TConstEndSemicolon) {
                break;
            }

            if ($tokens[$j] instanceof TNamespaceConstEndSemicolon) {
                $semicolonClass = TNamespaceConstEndSemicolon::class;
                break;
            }
        }

        $result[] = new $semicolonClass(AToken::SYNTHETIC, ';');
        $result[] = new TLineBreak(AToken::SYNTHETIC, '');
    }
}
