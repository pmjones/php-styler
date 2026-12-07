<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TPhpClosingTagRemoved extends AToken
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        if ($parser->source->findNextNonWhitespace() !== null) {
            TPhpClosingTag::parse($parser, $source);
            return;
        }

        if ($parser->inStatement()) {
            $semicolon = new PhpToken(ord(';'), ';', $source->line, $source->pos);
            $parser->parse($semicolon, TSemicolon::class);
        }
    }
}
