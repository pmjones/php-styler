<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

/**
 * Token: T_IMPLEMENTS
 *
 * Syntax: implements
 *
 * Reference: https://www.php.net/manual/en/language.oop5.interfaces.php Object Interfaces
 */
class TImplements extends AToken
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        $parser->add($source, static::class);

        if (! $parser->atNesting(TAnonymousClass::class)) {
            $parser->addSplit(new TSplitListComma(AToken::SYNTHETIC, ''));
        }
    }
}
