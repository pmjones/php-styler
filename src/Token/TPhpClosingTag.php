<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TPhpClosingTag extends AToken
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        $end = $parser->statementEnd();

        if ($end !== null) {
            $end::close($parser, $source);
        }

        $parser->popTernaryNesting();

        if (
            $parser->atNesting(TPhpEchoOpeningTag::class)
            || $parser->atNesting(TPhpEchoOpeningTagContinuation::class)
        ) {
            $parser->popNesting(
                TPhpEchoOpeningTag::class,
                TPhpEchoOpeningTagContinuation::class,
            );
        }

        $openingTag = $parser->source->findNextNonWhitespace();

        if (
            $openingTag !== null
            && $parser->source->getAt($openingTag)->is(T_OPEN_TAG)
            && self::continuesBracelessBody($parser)
        ) {
            $parser->parse($source, TPhpClosingTagContinuation::class);
            $parser->source->setOffset($openingTag);
            $parser->parse($parser->source->current(), TPhpOpeningTag::class);
            $parser->endBracelessBody($source);

            return;
        }

        if ($parser->atNesting(TOpeningBraceless::class)) {
            $semicolon = new PhpToken(ord(';'), ';', $source->line, $source->pos);
            $parser->parse($semicolon, TClosingBraceless::class);
        }

        if ($parser->source->hasContentAhead()) {
            $parser->parse($source, TPhpClosingTagContinuation::class);

            return;
        }

        $parser->add($source, static::class);
    }

    /**
     * Whether the code after the tags goes on with a braceless body that the
     * closing tag ends, or with one that holds it: the `else` or `elseif` of
     * an `if`, or the `while` of a `do`.
     */
    private static function continuesBracelessBody(Parser $parser) : bool
    {
        $nesting = $parser->listNesting();
        $continuation = $parser->source->peek()?->is([T_ELSE, T_ELSEIF]) === true;

        for (
            $i = count($nesting) - 1;
            $i > 0 && $nesting[$i] === TOpeningBraceless::class;
            $i -= 2
        ) {
            $owner = $nesting[$i - 1];

            if (
                $owner === TDo::class
                || (
                    $continuation
                    && ($owner === TIf::class || $owner === TElseif::class)
                )
            ) {
                return true;
            }
        }

        return false;
    }
}
