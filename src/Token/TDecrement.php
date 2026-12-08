<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

/**
 * Token: T_DEC
 *
 * Syntax: --
 *
 * Reference: https://www.php.net/manual/en/language.operators.increment.php incrementing/decrementing operators
 */
class TDecrement extends AToken
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        if ($parser->followsOperand()) {
            $parser->add($source, TPostDecrement::class);
            return;
        }

        $parser->add($source, TPreDecrement::class);
    }
}
