<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

/**
 * Token: T_OPEN_TAG
 *
 * Syntax: <?php, <? or <%
 *
 * Reference: https://www.php.net/manual/en/language.basic-syntax.phpmode.php escaping from HTML
 */
class TPhpOpeningTag extends AToken
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        $prev = $parser->getPrevParsed();

        $eol = strpos($source->text, "\n") !== false
            || strpos($source->text, "\r") !== false;

        if (
            $prev instanceof TInlineHtml
            && (! $eol || ! self::startsLine($parser, $prev))
        ) {
            // keep trailing space as part of the token text
            // so it survives spaceBefore:false on the next token
            $parser->add($source, TPhpOpeningTagContinuation::class);

            return;
        }

        $class = match (true) {
            $prev instanceof TInlineHtml => TPhpOpeningTagContinuation::class,
            $eol => self::class,
            default => TPhpOpeningTagInline::class,
        };
        $trimmed = rtrim($source->text);

        if (
            $class === TPhpOpeningTagInline::class
            && $trimmed !== $source->text
            && (
                $prev instanceof TPhpClosingTag
                || $prev instanceof TPhpClosingTagContinuation
            )
        ) {
            $parser->add(
                new PhpToken(
                    T_OPEN_TAG,
                    $trimmed . ' ',
                    $source->line,
                    $source->pos,
                ),
                TPhpOpeningTagContinuation::class,
            );

            return;
        }

        $openTagToken = new PhpToken(
            T_OPEN_TAG,
            $trimmed,
            $source->line,
            $source->pos,
        );

        $parser->add($openTagToken, $class);

        if ($class === TPhpOpeningTagContinuation::class) {
            $parser->lineBreak();
        }

        $whitespace = substr($source->text, strlen($trimmed));

        if ($whitespace === '') {
            return;
        }

        $parser->parse(
            new PhpToken(
                T_WHITESPACE,
                $whitespace,
                $source->line,
                $source->pos + strlen($trimmed),
            ),
            TWhitespace::class,
        );
    }

    /**
     * Whether the tag after the HTML starts its own line: the HTML ends with
     * a line break and indentation, or is only indentation at the start of
     * the file or after a closing tag that ended its line.
     */
    private static function startsLine(Parser $parser, TInlineHtml $html) : bool
    {
        if (preg_match('/\n[ \t]*$/', $html->text) === 1) {
            return true;
        }

        if (trim($html->text, " \t") !== '') {
            return false;
        }

        $before = $parser->getPrevParsed(1);

        return $before === null || str_ends_with($before->text, "\n");
    }
}
