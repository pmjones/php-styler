<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TElvisQuestion extends AToken implements ASplittableOperator, ATernaryNesting
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        if ($parser->getNesting() === TElvisColon::class) {
            $parser->popNesting(TElvisColon::class);
        }

        $parser->addNesting($source, self::class);
    }

    public function splitBefore(Parser $parser) : ?TSplit
    {
        return new TSplitTernary(AToken::SYNTHETIC, '');
    }
}
