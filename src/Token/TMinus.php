<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TMinus extends AToken
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        if ($parser->followsOperand()) {
            $parser->add($source, TBinaryMinus::class);
            return;
        }

        $parser->add($source, TUnaryMinus::class);
    }
}
