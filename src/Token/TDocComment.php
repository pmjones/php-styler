<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Line;
use PhpStyler\Parser;
use PhpToken;

/**
 * Token: T_DOC_COMMENT
 *
 * Syntax: /**
 *
 * Reference: https://www.php.net/manual/en/language.basic-syntax.comments.php PHPDoc style comments
 */
class TDocComment extends AToken implements ADocblock
{
    use DocblockParsing;

    public static function parse(Parser $parser, PhpToken $source) : void
    {
        if (! $parser->hasPrevLineBreak() || ! $parser->source->hasNextEol()) {
            $parser->addMidComment($source, TDocCommentMidStatement::class);
            return;
        }

        $prev = $parser->getPrevParsed();

        $leadsItem = $prev instanceof ASplittableComma
            || $prev instanceof ACommaListOpener
            || $prev instanceof TMatchOpeningBrace;

        $inList = $leadsItem
            && (
                is_a($parser->getNesting(), ACommaListOpener::class, true)
                || $parser->atNesting(TMatchOpeningBrace::class)
            );

        $class = match (true) {
            $inList => TDocCommentInList::class,
            $parser->startsStatement() => self::class,
            default => TDocCommentInStatement::class,
        };

        $parser->add($source, $class);
    }

    public function render(Line $line) : string
    {
        $indent = str_repeat($line->indentStr, $line->indent);
        $lines = explode("\n", $this->text);

        foreach ($lines as $i => &$l) {
            if ($i > 0) {
                $l = $indent . ' ' . ltrim($l);
            }
        }

        return implode("\n", $lines);
    }
}
