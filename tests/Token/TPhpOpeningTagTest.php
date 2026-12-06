<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TPhpOpeningTagTest extends TTestCase
{
    /**
     * @inheritdoc
     */
    public static function provide() : array
    {
        /** @php-styler-expansive */
        return [
            'plain' => [
                "<?php",
                [
                    TPhpOpeningTagInline::class,
                ],
                [
                ],
                self::REPORT_WHITESPACE,
            ],
            'space' => [
                "<?php ",
                [
                    TPhpOpeningTagInline::class,
                ],
                [
                ],
                self::REPORT_WHITESPACE,
            ],
            'spaces' => [
                "<?php    ",
                [
                    TPhpOpeningTagInline::class,
                ],
                [
                ],
                self::REPORT_WHITESPACE,
            ],
            'tab' => [
                "<?php\t",
                [
                    TPhpOpeningTagInline::class,
                ],
                [
                ],
                self::REPORT_WHITESPACE,
            ],
            'tabs' => [
                "<?php\t\t\t\t",
                [
                    TPhpOpeningTagInline::class,
                ],
                [
                ],
                self::REPORT_WHITESPACE,
            ],
            'newline' => [
                "<?php\n",
                [
                    TPhpOpeningTag::class,

                ],
                [],
                self::REPORT_WHITESPACE,

            ],
            'newlines' => [
                "<?php\n\n\n\n",
                [TPhpOpeningTag::class, TBlankLine::class],
                [],
                self::REPORT_WHITESPACE,
            ],
            'newline-and-spaces' => [
                "<?php\n    ",
                [
                    TPhpOpeningTag::class,

                ],
                [],
                self::REPORT_WHITESPACE,

            ],
            'newline-and-tabs' => [
                "<?php\n\t\t\t\t",
                [
                    TPhpOpeningTag::class,

                ],
                [],
                self::REPORT_WHITESPACE,
            ],
            'newline-after-inline-html' => [
                "<p>\n<?php\necho 1;",
                [
                    TInlineHtml::class,
                    TPhpOpeningTagContinuation::class,
                    TEcho::class,
                    TIntegerLiteral::class,
                    TEchoEndSemicolon::class,
                ],
            ],
            'newline-after-html-mid-line' => [
                "<?php echo 0; ?>\n<p>\n<b><?php\necho 1;",
                [
                    TPhpOpeningTagInline::class,
                    TEcho::class,
                    TIntegerLiteral::class,
                    TEchoEndSemicolon::class,
                    TPhpClosingTagContinuation::class,
                    TInlineHtml::class,
                    TPhpOpeningTagContinuation::class,
                    TEcho::class,
                    TIntegerLiteral::class,
                    TEchoEndSemicolon::class,
                    TLineBreak::class,
                ],
                [],
                self::REPORT_SYNTHETIC,
            ],
            'newline-after-indent-mid-line' => [
                "<?php echo 0; ?>  <?php\necho 1;",
                [
                    TPhpOpeningTagInline::class,
                    TEcho::class,
                    TIntegerLiteral::class,
                    TEchoEndSemicolon::class,
                    TPhpClosingTagContinuation::class,
                    TInlineHtml::class,
                    TPhpOpeningTagContinuation::class,
                    TEcho::class,
                    TIntegerLiteral::class,
                    TEchoEndSemicolon::class,
                    TLineBreak::class,
                ],
                [],
                self::REPORT_SYNTHETIC,
            ],
            'newline-after-indent-on-own-line' => [
                "<?php echo 0; ?>\n  <?php\necho 1;",
                [
                    TPhpOpeningTagInline::class,
                    TEcho::class,
                    TIntegerLiteral::class,
                    TEchoEndSemicolon::class,
                    TPhpClosingTagContinuation::class,
                    TInlineHtml::class,
                    TPhpOpeningTagContinuation::class,
                    TLineBreak::class,
                    TEcho::class,
                    TIntegerLiteral::class,
                    TEchoEndSemicolon::class,
                    TLineBreak::class,
                ],
                [],
                self::REPORT_SYNTHETIC,
            ],
        ];
    }
}
