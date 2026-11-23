<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TEchoCommaTest extends TTestCase
{
    /**
     * @inheritdoc
     */
    public static function provide() : array
    {
        /** @php-styler-expansive */
        return [
            'basic' => [
                <<<'CODE'
                <?php
                echo $a, $b, $c;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TEcho::class,
                    TVariable::class,
                    TEchoComma::class,
                    TVariable::class,
                    TEchoComma::class,
                    TVariable::class,
                    TEchoEndSemicolon::class,
                ],
            ],
            'short-echo-tag' => [
                <<<'CODE'
                <p><?= $a, $b ?></p>
                CODE,
                [
                    TInlineHtml::class,
                    TPhpEchoOpeningTagContinuation::class,
                    TVariable::class,
                    TEchoComma::class,
                    TVariable::class,
                    TPhpClosingTagContinuation::class,
                    TInlineHtml::class,
                ],
            ],
            'short-echo-tag-then-echo' => [
                <<<'CODE'
                <?= $a; echo $b, $c ?>
                CODE,
                [
                    TPhpEchoOpeningTag::class,
                    TVariable::class,
                    TSemicolon::class,
                    TEcho::class,
                    TVariable::class,
                    TEchoComma::class,
                    TVariable::class,
                    TPhpClosingTag::class,
                ],
            ],
        ];
    }
}
