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
                T_CLASS_C,
                T_DIR,
                T_FILE,
                T_FUNC_C,
                T_LINE,
                T_METHOD_C,
                T_NS_C,
                T_PROPERTY_C,
                T_TRAIT_C,
                ']',
                ')',
            ])
                || $prev instanceof TDoubleQuoteClosing
                || $prev instanceof TDynamicMemberClosingBrace
                || $prev instanceof TDynamicVariableClosingBrace
        ) {
            $parser->parse($source, TArrayElementOpeningBracket::class);
            return;
        }

        $parser->parse($source, TArrayOpeningBracket::class);
    }
}
