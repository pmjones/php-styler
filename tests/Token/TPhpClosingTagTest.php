<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TPhpClosingTagTest extends TTestCase
{
    /**
     * @inheritdoc
     */
    public static function provide() : array
    {
        /** @php-styler-expansive */
        return [
            'close-tag' => [
                <<<'CODE'
                <?php echo 1; ?>
                CODE,
                [
                    TPhpOpeningTagInline::class,
                    TEcho::class,
                    TIntegerLiteral::class,
                    TEchoEndSemicolon::class,
                    TPhpClosingTag::class,
                ],
            ],
            'continues-to-comment-only-block' => [
                <<<'CODE'
                <?php echo 1; ?>
                <?php /* c */
                CODE,
                [
                    TPhpOpeningTagInline::class,
                    TEcho::class,
                    TIntegerLiteral::class,
                    TEchoEndSemicolon::class,
                    TPhpClosingTagContinuation::class,
                    TPhpOpeningTagContinuation::class,
                    TCommentStarredMidStatement::class,
                ],
            ],
            'ends-global-in-block' => [
                <<<'CODE'
                <?php function f() { global $a ?>
                <p>Hi</p>
                <?php }
                CODE,
                [
                    TPhpOpeningTagInline::class,
                    TFunction::class,
                    TFunctionName::class,
                    TParamsOpeningParen::class,
                    TParamsClosingParen::class,
                    TFunctionOpeningBrace::class,
                    TGlobal::class,
                    TVariable::class,
                    TPhpClosingTagContinuation::class,
                    TInlineHtml::class,
                    TPhpOpeningTagContinuation::class,
                    TFunctionClosingBrace::class,
                ],
            ],
            'ends-static-in-block' => [
                <<<'CODE'
                <?php function f() { static $a ?>
                <p>Hi</p>
                <?php }
                CODE,
                [
                    TPhpOpeningTagInline::class,
                    TFunction::class,
                    TFunctionName::class,
                    TParamsOpeningParen::class,
                    TParamsClosingParen::class,
                    TFunctionOpeningBrace::class,
                    TStaticVar::class,
                    TVariable::class,
                    TPhpClosingTagContinuation::class,
                    TInlineHtml::class,
                    TPhpOpeningTagContinuation::class,
                    TFunctionClosingBrace::class,
                ],
            ],
        ];
    }
}
