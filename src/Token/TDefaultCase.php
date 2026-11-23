<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TDefaultCase extends AToken implements ACaseNesting
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        if ($parser->atNesting(TCaseColon::class)) {
            $parser->popNesting(TCaseColon::class);

            $parser->popNesting(ACaseNesting::class);

            $parser->parse($source, TDefaultAfterCase::class);
            return;
        }

        $parser->addNesting($source, self::class);
    }
}
