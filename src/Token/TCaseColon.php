<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TCaseColon extends AnOpeningStructure
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        if ($parser->source->peek()?->is([T_CASE, T_DEFAULT])) {
            $parser->popNesting(ACaseNesting::class);

            $parser->add($source, TCaseFallthroughColon::class);
            return;
        }

        $parser->addNesting($source, self::class);

        $parser->indentIncr();
    }
}
