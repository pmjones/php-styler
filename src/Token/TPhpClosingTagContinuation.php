<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TPhpClosingTagContinuation extends APhpClosingTag
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        // only remove style-inserted line breaks; keep source-originating ones
        if (! $parser->source->hasPrevEol()) {
            $parser->removeTrailingLineBreaks();
            $parser->space();
        }

        $parser->add($source, static::class);
    }
}
