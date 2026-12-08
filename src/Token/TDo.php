<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

/**
 * Token: T_DO
 *
 * Syntax: do
 *
 * Reference: https://www.php.net/manual/en/control-structures.do.while.php do..while
 */
class TDo extends AToken
{
    public const OPENING_BRACE = TDoOpeningBrace::class;

    public const CLOSING_BRACELESS = TDoClosingBraceless::class;

    public static function parse(Parser $parser, PhpToken $source) : void
    {
        $parser->addNesting($source, self::class);

        if (! $parser->source->peek()?->is('{')) {
            $parser->parse($source, TOpeningBraceless::class);
        }
    }
}
