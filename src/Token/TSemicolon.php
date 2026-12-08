<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TSemicolon extends AToken
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        $end = $parser->statementEnd();

        if ($end !== null) {
            $parser->parse($source, $end);
            $parser->popTernaryNesting();

            if ($parser->atNesting(TOpeningBraceless::class)) {
                $parser->endBracelessBody($source);
            }

            return;
        }

        if ($parser->atNesting(TOpeningBraceless::class)) {
            $parser->parse($source, TClosingBraceless::class);
            return;
        }

        $parser->add($source, self::class);
    }
}
