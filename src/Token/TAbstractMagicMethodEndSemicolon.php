<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TAbstractMagicMethodEndSemicolon extends TAbstractMethodEndSemicolon
{
    public static function close(Parser $parser, PhpToken $source) : void
    {
        if ($parser->atNesting(TReturnColon::class)) {
            $parser->popNesting(TReturnColon::class);
        }

        $parser->popNesting(TMagicMethod::class);
    }

    public function memberType() : string
    {
        return AMemberClosing::MAGIC_METHOD;
    }
}
