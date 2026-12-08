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

        if (! $parser->source->peek()?->is(['{', ':', ';', T_CLOSE_TAG])) {
            $parser->parse($source, TOpeningBraceless::class);
        }
    }
}
