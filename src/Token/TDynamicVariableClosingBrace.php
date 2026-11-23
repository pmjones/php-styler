<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TDynamicVariableClosingBrace extends AToken implements
    AnExpressionClosingBrace
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        $parser->closeNesting(
            $source,
            self::class,
            TDynamicVariableOpeningBrace::class,
        );
    }
}
