<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

/**
 * Token: T_AS
 *
 * Syntax: as
 *
 * Reference: https://www.php.net/manual/en/control-structures.foreach.php foreach
 */
class TAs extends AToken
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        $parseClass = match ($parser->getNesting()) {
            TForeachOpeningParen::class => TForeachAs::class,

            TUse::class,
            TUseFunction::class,
            TUseConst::class,
            TUseOpeningBrace::class,
            TUseFunctionOpeningBrace::class,
            TUseConstOpeningBrace::class => TUseAs::class,

            TUseTraitOpeningBrace::class => TUseTraitAs::class,

            // @codeCoverageIgnoreStart
            // defensive: T_AS only appears in foreach / use-import /
            // use-trait contexts
            default => self::class,
            // @codeCoverageIgnoreEnd
        };

        $parser->add($source, $parseClass);
    }
}
