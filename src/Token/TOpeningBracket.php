<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TOpeningBracket extends AToken
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        if ($parser->followsOperand()) {
            $parser->parse($source, TArrayElementOpeningBracket::class);
            return;
        }

        $parser->parse($source, TArrayOpeningBracket::class);
    }
}
