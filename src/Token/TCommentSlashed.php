<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TCommentSlashed extends AToken implements ADocblock
{
    use DocblockParsing;

    public static function parse(Parser $parser, PhpToken $source) : void
    {
        if (in_array($parser->getPrevParsed()?->text, ['(', '['], true)) {
            if ($parser->coversSameLine($source)) {
                $parser->space();
            } else {
                $parser->lineBreak(false);
            }
        }

        if ($parser->hasPrevLineBreak()) {
            $parser->add($source, TCommentSlashed::class);
            return;
        }

        $parser->addMidComment($source, TCommentSlashedMidStatement::class);
    }
}
