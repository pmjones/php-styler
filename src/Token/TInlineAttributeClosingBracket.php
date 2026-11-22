<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TInlineAttributeClosingBracket extends AToken implements ATypeOpener
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        $parser->closeNesting($source, self::class, TInlineAttribute::class);

        if ($parser->source->hasNextEol()) {
            $parser->lineBreak();
        } else {
            $parser->addSplit(new TSplitAttribute(AToken::SYNTHETIC, ''));
        }
    }
}
