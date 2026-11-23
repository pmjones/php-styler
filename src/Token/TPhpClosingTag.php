<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TPhpClosingTag extends AToken
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        $parser->popTernaryNesting();

        // closing tag acts as semicolon for short echo tags
        if ($parser->atNesting(TEcho::class)) {
            $parser->popNesting(TEcho::class);
        }

        if ($parser->atNesting(TOpeningBraceless::class)) {
            $semicolon = new PhpToken(ord(';'), ';', $source->line, $source->pos);
            $parser->parse($semicolon, TClosingBraceless::class);
        }

        if ($parser->source->peek() !== null) {
            $parser->parse($source, TPhpClosingTagContinuation::class);

            return;
        }

        $parser->add($source, static::class);
    }
}
