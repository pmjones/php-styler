<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

/**
 * Token: T_FN
 *
 * Syntax: fn
 *
 * Reference: https://www.php.net/manual/en/functions.arrow.php arrow functions (available as of PHP 7.4.0)
 */
class TFn extends AToken
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        $prev = $parser->getPrevParsed();

        if ($prev instanceof TStatic) {
            $prev = $parser->getPrevParsed(1);
        }

        $fn = $parser->addNesting($source, self::class);

        $fn->operand = $prev instanceof ASplittableOperator
            && ! $prev->is(T_DOUBLE_ARROW);
    }

    public bool $operand = false;
}
