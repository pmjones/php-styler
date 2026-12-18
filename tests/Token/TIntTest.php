<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TIntTest extends TTestCase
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
                function foo(int $bar) {}
                CODE,
                [
                    TPhpOpeningTag::class,
                    TFunction::class,
                    TFunctionName::class,
                    TParamsOpeningParen::class,
                    TInt::class,
                    TVariable::class,
                    TParamsClosingParen::class,
                    TFunctionOpeningBrace::class,
                    TFunctionClosingBrace::class,
                ],
            ],
            'integer-param' => [
                <<<'CODE'
                <?php
                function foo(integer $bar) {}
                CODE,
                [
                    TPhpOpeningTag::class,
                    TFunction::class,
                    TFunctionName::class,
                    TParamsOpeningParen::class,
                    TUnqualifiedName::class,
                    TVariable::class,
                    TParamsClosingParen::class,
                    TFunctionOpeningBrace::class,
                    TFunctionClosingBrace::class,
                ],
            ],
            'integer-return' => [
                <<<'CODE'
                <?php
                function foo() : integer {
                }
                CODE,
                [
                    TPhpOpeningTag::class,
                    TFunction::class,
                    TFunctionName::class,
                    TParamsOpeningParen::class,
                    TParamsClosingParen::class,
                    TReturnColon::class,
                    TUnqualifiedName::class,
                    TFunctionOpeningBrace::class,
                    TFunctionClosingBrace::class,
                ],
            ],
            'integer-class-name' => [
                <<<'CODE'
                <?php
                class Integer extends Number {}
                $foo = new Integer();
                $bar = Integer::ZERO;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TClass::class,
                    TClassName::class,
                    TExtends::class,
                    TUnqualifiedName::class,
                    TClassOpeningBrace::class,
                    TClassClosingBrace::class,
                    TVariable::class,
                    TAssign::class,
                    TNew::class,
                    TUnqualifiedName::class,
                    TArgsOpeningParen::class,
                    TArgsClosingParen::class,
                    TSemicolon::class,
                    TVariable::class,
                    TAssign::class,
                    TUnqualifiedName::class,
                    TMemberDoubleColon::class,
                    TStaticMemberName::class,
                    TSemicolon::class,
                ],
            ],
        ];
    }
}
