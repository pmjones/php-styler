<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TFunctionClosingBrace extends AMemberClosing implements AClosingStructure
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        $parser->closeStatementBody($source, self::class, TFunction::class);
    }

    public function memberType() : string
    {
        return AMemberClosing::METHOD;
    }
}
