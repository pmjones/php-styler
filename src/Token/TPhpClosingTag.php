<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TPhpClosingTag extends APhpClosingTag
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        $end = $parser->statementEnd();
        $statementEnd = null;

        if ($end !== null) {
            $end::close($parser, $source);
            $semicolon = new PhpToken(ord(';'), ';', $source->line, $source->pos);
            $statementEnd = $parser->newToken($semicolon, $end);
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
            self::addContinuation($parser, $source, $statementEnd);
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
            self::addContinuation($parser, $source, $statementEnd);

            return;
        }

        $parser->add($source, static::class)->statementEnd = $statementEnd;
    }

    private static function addContinuation(
        Parser $parser,
        PhpToken $source,
        ?AToken $statementEnd,
    ) : void
    {
        $parser->parse($source, TPhpClosingTagContinuation::class);
        $tag = $parser->getPrevParsed();

        if ($tag instanceof APhpClosingTag) {
            $tag->statementEnd = $statementEnd;
        }
    }

    /**
     * Whether the code after the tags goes on with a braceless body that the
     * closing tag ends, or with one that holds it: the `else` or `elseif` of
     * an `if`, or the `while` of a `do`.
     */
    private static function continuesBracelessBody(Parser $parser) : bool
    {
        $nesting = $parser->listNesting();
        $next = $parser->source->peek();

        for (
            $i = count($nesting) - 1;
            $i > 0 && $nesting[$i] === TOpeningBraceless::class;
            $i -= 2
        ) {
            if ($nesting[$i - 1]::isContinuedBy($next)) {
                return true;
            }
        }

        return false;
    }
}
