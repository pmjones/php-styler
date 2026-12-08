<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TAbstractMethodEndSemicolon extends AMemberClosing implements AStatementEnd
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        static::close($parser, $source);
        $parser->add($source, static::class);
    }

    public static function close(Parser $parser, PhpToken $source) : void
    {
        if ($parser->atNesting(TReturnColon::class)) {
            $parser->popNesting(TReturnColon::class);
        }

        $parser->popNesting(TFunction::class);
    }

    public function memberType() : string
    {
        return AMemberClosing::METHOD;
    }
}
