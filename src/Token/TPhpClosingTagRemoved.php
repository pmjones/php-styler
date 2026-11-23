<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TPhpClosingTagRemoved extends AToken
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        if ($parser->source->peek() !== null) {
            TPhpClosingTag::parse($parser, $source);
            return;
        }

        $prev = $parser->getPrevParsed();

        if ($prev !== null && ! $prev->endsStatement()) {
            $semicolon = new PhpToken(ord(';'), ';', $source->line, $source->pos);
            $parser->parse($semicolon, TSemicolon::class);
        }
    }
}
