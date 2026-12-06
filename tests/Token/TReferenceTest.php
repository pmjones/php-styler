<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TReferenceTest extends TTestCase
{
    /**
     * @inheritdoc
     */
    public static function provide() : array
    {
        /** @php-styler-expansive */
        return [
            'after-literal-type' => [
                <<<'CODE'
                <?php
                function foo(int|null &$bar, false &...$baz)
                {
                }
                CODE,
                [
                    TPhpOpeningTag::class,
                    TFunction::class,
                    TFunctionName::class,
                    TParamsOpeningParen::class,
                    TInt::class,
                    TUnion::class,
                    TNull::class,
                    TReference::class,
                    TVariable::class,
                    TParamsComma::class,
                    TFalse::class,
                    TReference::class,
                    TVariadicEllipsis::class,
                    TVariable::class,
                    TParamsClosingParen::class,
                    TFunctionOpeningBrace::class,
                    TFunctionClosingBrace::class,
                ],
            ],
            'pass-by-reference' => [
                <<<'CODE'
                <?php
                function foo(&$bar)
                {
                }
                CODE,
                [
                    TPhpOpeningTag::class,
                    TFunction::class,
                    TFunctionName::class,
                    TParamsOpeningParen::class,
                    TReference::class,
                    TVariable::class,
                    TParamsClosingParen::class,
                    TFunctionOpeningBrace::class,
                    TFunctionClosingBrace::class,
                ],
            ],
            'return-by-reference' => [
                <<<'CODE'
                <?php
                function &foo()
                {
                }
                CODE,
                [
                    TPhpOpeningTag::class,
                    TFunction::class,
                    TReference::class,
                    TFunctionName::class,
                    TParamsOpeningParen::class,
                    TParamsClosingParen::class,
                    TFunctionOpeningBrace::class,
                    TFunctionClosingBrace::class,
                ],
            ],
            'closure-return-by-reference' => [
                <<<'CODE'
                <?php
                $foo = function &() {
                };
                CODE,
                [
                    TPhpOpeningTag::class,
                    TVariable::class,
                    TAssign::class,
                    TAnonymousFunction::class,
                    TReference::class,
                    TParamsOpeningParen::class,
                    TParamsClosingParen::class,
                    TAnonymousFunctionOpeningBrace::class,
                    TAnonymousFunctionClosingBrace::class,
                    TSemicolon::class,
                ],
            ],
            'arrow-return-by-reference' => [
                <<<'CODE'
                <?php
                $foo = fn &() => null;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TVariable::class,
                    TAssign::class,
                    TFn::class,
                    TReference::class,
                    TParamsOpeningParen::class,
                    TParamsClosingParen::class,
                    TFnDoubleArrow::class,
                    TNull::class,
                    TFnEndSemicolon::class,
                ],
            ],
        ];
    }
}
