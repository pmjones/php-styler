<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TForSemicolon extends ASplittableComma implements AStatementEnd
{
    protected const SPLIT_CLASS = TSplitForSemicolon::class;

    public static function parse(Parser $parser, PhpToken $source) : void
    {
        if (
            $parser->getPrevParsed() instanceof TForOpeningParen
            || $parser->getPrevParsed() instanceof TLoopEmptySemicolon
        ) {
            $parser->add($source, TLoopEmptySemicolon::class);

            return;
        }

        $parser->add($source, self::class);
    }

    public static function close(Parser $parser, PhpToken $source) : void
    {
    }

    public function endsStatement() : bool
    {
        return false;
    }
}
