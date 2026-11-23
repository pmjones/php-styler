<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TLogicalOrAsBooleanOr extends ALogicalAsBoolean
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        if (self::hasRival($parser, [T_LOGICAL_AND, T_LOGICAL_XOR])) {
            TLogicalOr::parse($parser, $source);
            return;
        }

        $source = new PhpToken(T_BOOLEAN_OR, '||', $source->line, $source->pos);
        $parser->add($source, TBooleanOr::class);

        if ($parser->getStyle(TBooleanOr::class)->spaceAfter !== false) {
            $parser->space();
        }
    }
}
