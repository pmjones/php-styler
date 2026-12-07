<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TOpeningBracket extends AToken
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        $prev = $parser->getPrevParsed();

        if (
            $prev?->is([
                T_VARIABLE,
                T_STRING,
                T_NAME_QUALIFIED,
                T_NAME_FULLY_QUALIFIED,
                T_NAME_RELATIVE,
                T_CONSTANT_ENCAPSED_STRING,
                T_STRING_VARNAME,
                ']',
                ')',
            ])
                || $prev instanceof TDynamicMemberClosingBrace
                || $prev instanceof TDynamicVariableClosingBrace
        ) {
            $parser->parse($source, TArrayElementOpeningBracket::class);
            return;
        }

        $parser->parse($source, TArrayOpeningBracket::class);
    }
}
