<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TPhpClosingTagRemoved extends AToken
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        if ($parser->source->peek() !== null) {
            TPhpClosingTag::parse($parser, $source);
            return;
        }

        $prev = $parser->getPrevParsed();

        $ended = $prev === null
            || in_array($prev->text, [';', '}'], true)
            || str_starts_with($prev->text, '<?');

        if (! $ended) {
            $semicolon = new PhpToken(ord(';'), ';', $source->line, $source->pos);
            $parser->parse($semicolon, TSemicolon::class);
        }
    }
}
