<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TDot extends AnAdditionOperator
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        $numbers = [T_LNUMBER, T_DNUMBER];

        if (
            $parser->getPrevParsed()?->is($numbers)
            || $parser->source->peek()?->is($numbers)
        ) {
            $parser->add($source, TDotNextToNumber::class);
            return;
        }

        parent::parse($parser, $source);
    }
}
