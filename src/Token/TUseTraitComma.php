<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TUseTraitComma extends AToken
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        // conflict resolution (use A, B { ... }) — keep comma
        $sourceCount = $parser->source->count();
        $offset = $parser->source->offset();

        for ($i = $offset + 1; $i < $sourceCount; $i ++) {
            $token = $parser->source->getAt($i);

            if ($token->is(';')) {
                break; // simple trait use — expand
            }

            if ($token->is('{')) {
                $parser->add($source, static::class);
                return;
            }
        }

        $name = $parser->source->findNextNonIgnorable($offset + 1);

        // expand: close current trait use, open new one
        $closer = new PhpToken(ord(';'), ';');
        $parser->parse($closer, TUseTraitEndSemicolon::class);

        $opener = new PhpToken(T_USE, 'use');
        $parser->source->splice($name ?? $sourceCount, 0, [$opener]);
    }
}
