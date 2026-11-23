<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TLogicalAndAsBooleanAnd extends ALogicalAsBoolean
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        if (self::hasRival($parser, [T_BOOLEAN_OR])) {
            TLogicalAnd::parse($parser, $source);
            return;
        }

        $source = new PhpToken(T_BOOLEAN_AND, '&&', $source->line, $source->pos);
        $parser->add($source, TBooleanAnd::class);

        if ($parser->getStyle(TBooleanAnd::class)->spaceAfter !== false) {
            $parser->space();
        }
    }
}
