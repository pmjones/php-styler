<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TDoTest extends TTestCase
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
                do {
                } while ($foo);
                CODE,
                [
                    TPhpOpeningTag::class,
                    TDo::class,
                    TDoOpeningBrace::class,
                    TDoContinuationBrace::class,
                    TWhile::class,
                    TWhileOpeningParen::class,
                    TVariable::class,
                    TWhileClosingParen::class,
                    TDoWhileEndSemicolon::class,
                ],
            ],
            'ended-by-closing-tag' => [
                '<?php do { } while ($foo) ?> x <?php $bar = ($baz);',
                [
                    TPhpOpeningTagInline::class,
                    TDo::class,
                    TDoOpeningBrace::class,
                    TDoContinuationBrace::class,
                    TWhile::class,
                    TWhileOpeningParen::class,
                    TVariable::class,
                    TWhileClosingParen::class,
                    TPhpClosingTagContinuation::class,
                    TInlineHtml::class,
                    TPhpOpeningTagContinuation::class,
                    TVariable::class,
                    TAssign::class,
                    TExpressionOpeningParen::class,
                    TVariable::class,
                    TExpressionClosingParen::class,
                    TSemicolon::class,
                ],
            ],
            'braceless' => [
                <<<'CODE'
                <?php
                do $foo++; while ($foo);
                $bar = ($baz);
                CODE,
                [
                    TPhpOpeningTag::class,
                    TDo::class,
                    TDoOpeningBrace::class,
                    TVariable::class,
                    TPostIncrement::class,
                    TSemicolon::class,
                    TDoContinuationBrace::class,
                    TWhile::class,
                    TWhileOpeningParen::class,
                    TVariable::class,
                    TWhileClosingParen::class,
                    TDoWhileEndSemicolon::class,
                    TVariable::class,
                    TAssign::class,
                    TExpressionOpeningParen::class,
                    TVariable::class,
                    TExpressionClosingParen::class,
                    TSemicolon::class,
                ],
            ],
        ];
    }
}
