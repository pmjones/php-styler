<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TEnumCase extends AToken implements AStatementNesting
{
    public const END_SEMICOLON = TEnumCaseEndSemicolon::class;

    public static function parse(Parser $parser, PhpToken $source) : void
    {
        $parser->addNesting($source, self::class);
        $parser->source->reclassifyNextAsName();
    }
}
