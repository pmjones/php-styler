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

        // closing tag ends the statement it interrupts
        while ($parser->atNesting(AStatementNesting::class)) {
            $parser->popNesting($parser->getNesting());
        }

        if ($parser->atNesting(TOpeningBraceless::class)) {
            $semicolon = new PhpToken(ord(';'), ';', $source->line, $source->pos);
            $parser->parse($semicolon, TClosingBraceless::class);
        }

        if ($parser->source->findNextNonWhitespace() !== null) {
            $parser->parse($source, TPhpClosingTagContinuation::class);

            return;
        }

        $parser->add($source, static::class);
    }
}
