<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TConstEndSemicolon extends AMemberClosing implements AStatementEnd
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        self::close($parser, $source);
        $parser->add($source, self::class);
    }

    public static function close(Parser $parser, PhpToken $source) : void
    {
        $parser->popNesting(TConst::class);
    }

    public function memberType() : string
    {
        return AMemberClosing::CONSTANT;
    }
}
