<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Exception;
use PhpStyler\Parser;
use PhpToken;

class TOpeningBraceless extends AnOpeningStructure
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        $braceClass = $parser->nestingStack->getOpeningBrace();

        // Enforces the invariant that only a structure that may go without
        // braces gets a braceless body; reached only from malformed source
        // (e.g. `switch (...) echo 1;`). Pinned by ParserResilienceTest.
        if (! $parser->atNesting(ABracelessOwner::class) || $braceClass === null) {
            throw Exception::fromParser(
                "Unknown kind of opening braceless on line {$source->line}"
                    . " at position {$source->pos}",
                $parser,
                $source,
            );
        }

        $synthetic = new \PhpToken($source->id, '{', $source->line, $source->pos);
        $parser->add($synthetic, $braceClass);
        $parser->pushNesting($source, self::class);
        $parser->indentIncr();
    }
}
