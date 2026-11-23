<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

/**
 * Token: T_GLOBAL
 *
 * Syntax: global
 *
 * Reference: https://www.php.net/manual/en/language.variables.scope.php variable scope
 */
class TGlobal extends AToken implements AStatementNesting
{
    public const END_SEMICOLON = TGlobalEndSemicolon::class;

    public static function parse(Parser $parser, PhpToken $source) : void
    {
        $parser->addNesting($source, self::class);
    }
}
