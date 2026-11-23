<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TAnonymousFunction extends AToken
{
    public const OPENING_BRACE = TAnonymousFunctionOpeningBrace::class;

    public const CLOSING_BRACE = TAnonymousFunctionClosingBrace::class;

    public static function parse(Parser $parser, PhpToken $source) : void
    {
        $parser->addNesting($source, self::class);
    }
}
