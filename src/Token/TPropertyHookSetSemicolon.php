<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TPropertyHookSetSemicolon extends AToken implements AStatementEnd
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        self::close($parser, $source);
        $parser->add($source, self::class);
    }

    public static function close(Parser $parser, PhpToken $source) : void
    {
        if ($parser->atNesting(TPropertyHookSetDoubleArrow::class)) {
            $parser->popNesting(TPropertyHookSetDoubleArrow::class);
        }

        $parser->popNesting(TPropertyHookSet::class);
    }
}
