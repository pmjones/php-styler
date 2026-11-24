<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TTernaryColonTest extends TTestCase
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
                $foo = $bar ? 1 : 2;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TVariable::class,
                    TAssign::class,
                    TVariable::class,
                    TTernaryQuestion::class,
                    TIntegerLiteral::class,
                    TTernaryColon::class,
                    TIntegerLiteral::class,
                    TTernaryEndSemicolon::class,
                ],
            ],
            'after-arrow-function' => [
                <<<'CODE'
                <?php
                $foo = $bar ? fn () => 1 : 2;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TVariable::class,
                    TAssign::class,
                    TVariable::class,
                    TTernaryQuestion::class,
                    TFn::class,
                    TParamsOpeningParen::class,
                    TParamsClosingParen::class,
                    TFnDoubleArrow::class,
                    TIntegerLiteral::class,
                    TTernaryColon::class,
                    TIntegerLiteral::class,
                    TTernaryEndSemicolon::class,
                ],
            ],
            'after-nested-arrow-functions' => [
                <<<'CODE'
                <?php
                $foo = $bar ? fn () => fn () => 1 : 2;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TVariable::class,
                    TAssign::class,
                    TVariable::class,
                    TTernaryQuestion::class,
                    TFn::class,
                    TParamsOpeningParen::class,
                    TParamsClosingParen::class,
                    TFnDoubleArrow::class,
                    TFn::class,
                    TParamsOpeningParen::class,
                    TParamsClosingParen::class,
                    TFnDoubleArrow::class,
                    TIntegerLiteral::class,
                    TTernaryColon::class,
                    TIntegerLiteral::class,
                    TTernaryEndSemicolon::class,
                ],
            ],
            'after-yield' => [
                <<<'CODE'
                <?php
                $foo = $bar ? yield 1 : 2;
                $foo = $bar ? yield : 2;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TVariable::class,
                    TAssign::class,
                    TVariable::class,
                    TTernaryQuestion::class,
                    TYield::class,
                    TIntegerLiteral::class,
                    TTernaryColon::class,
                    TIntegerLiteral::class,
                    TTernaryEndSemicolon::class,
                    TVariable::class,
                    TAssign::class,
                    TVariable::class,
                    TTernaryQuestion::class,
                    TYield::class,
                    TTernaryColon::class,
                    TIntegerLiteral::class,
                    TTernaryEndSemicolon::class,
                ],
            ],
            'after-arrow-function-yield' => [
                <<<'CODE'
                <?php
                $foo = $bar ? fn () => yield 1 : 2;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TVariable::class,
                    TAssign::class,
                    TVariable::class,
                    TTernaryQuestion::class,
                    TFn::class,
                    TParamsOpeningParen::class,
                    TParamsClosingParen::class,
                    TFnDoubleArrow::class,
                    TYield::class,
                    TIntegerLiteral::class,
                    TTernaryColon::class,
                    TIntegerLiteral::class,
                    TTernaryEndSemicolon::class,
                ],
            ],
        ];
    }
}
