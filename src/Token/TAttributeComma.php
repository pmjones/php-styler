<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TAttributeComma extends AToken
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        $name = $parser->source
            ->findNextNonIgnorable($parser->source->offset() + 1);

        // trailing comma before ] — skip silently
        if ($name === null || $parser->source->getAt($name)->is(']')) {
            return;
        }

        // expand: close current attribute group, open new one
        $closer = new PhpToken(ord(']'), ']');

        if ($parser->atNesting(TInlineAttribute::class)) {
            $parser->parse($closer, TInlineAttributeClosingBracket::class);
        } else {
            $parser->parse($closer, TAttributeClosingBracket::class);
        }

        $opener = new PhpToken(T_ATTRIBUTE, '#[');
        $parser->source->splice($name, 0, [$opener]);
    }
}
