<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TDeclareDirectivesClosingParen extends AToken
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        $parser->closeNesting(
            $source,
            self::class,
            TDeclareDirectivesOpeningParen::class,
        );

        $parser->beginBody($source);
    }
}
