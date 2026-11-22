<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TDnfOpeningParenTest extends TTestCase
{
    /**
     * @inheritdoc
     */
    public static function provide() : array
    {
        /** @php-styler-expansive */
        return [
            'after-params-opening-paren' => [
                <<<'CODE'
                <?php
                function f((A&B)|null $x)
                {
                }
                CODE,
                [
                    TPhpOpeningTag::class,
                    TFunction::class,
                    TFunctionName::class,
                    TParamsOpeningParen::class,
                    TDnfOpeningParen::class,
                    TUnqualifiedName::class,
                    TIntersection::class,
                    TUnqualifiedName::class,
                    TDnfClosingParen::class,
                    TUnion::class,
                    TNull::class,
                    TVariable::class,
                    TParamsClosingParen::class,
                    TFunctionOpeningBrace::class,
                    TFunctionClosingBrace::class,
                ],
            ],
            'after-union' => [
                <<<'CODE'
                <?php
                function f(C|(A&B) $x)
                {
                }
                CODE,
                [
                    TPhpOpeningTag::class,
                    TFunction::class,
                    TFunctionName::class,
                    TParamsOpeningParen::class,
                    TUnqualifiedName::class,
                    TUnion::class,
                    TDnfOpeningParen::class,
                    TUnqualifiedName::class,
                    TIntersection::class,
                    TUnqualifiedName::class,
                    TDnfClosingParen::class,
                    TVariable::class,
                    TParamsClosingParen::class,
                    TFunctionOpeningBrace::class,
                    TFunctionClosingBrace::class,
                ],
            ],
            'after-const' => [
                <<<'CODE'
                <?php
                class C
                {
                    const (A&B)|null FOO = null;
                }
                CODE,
                [
                    TPhpOpeningTag::class,
                    TClass::class,
                    TClassName::class,
                    TClassOpeningBrace::class,
                    TConst::class,
                    TDnfOpeningParen::class,
                    TUnqualifiedName::class,
                    TIntersection::class,
                    TUnqualifiedName::class,
                    TDnfClosingParen::class,
                    TUnion::class,
                    TNull::class,
                    TUnknownString::class,
                    TAssignConst::class,
                    TNull::class,
                    TConstEndSemicolon::class,
                    TClassClosingBrace::class,
                ],
            ],
            'after-static-modifier' => [
                <<<'CODE'
                <?php
                class C
                {
                    public static (A&B)|null $p;
                }
                CODE,
                [
                    TPhpOpeningTag::class,
                    TClass::class,
                    TClassName::class,
                    TClassOpeningBrace::class,
                    TPublic::class,
                    TStatic::class,
                    TDnfOpeningParen::class,
                    TUnqualifiedName::class,
                    TIntersection::class,
                    TUnqualifiedName::class,
                    TDnfClosingParen::class,
                    TUnion::class,
                    TNull::class,
                    TVariable::class,
                    TPropertyEndSemicolon::class,
                    TClassClosingBrace::class,
                ],
            ],
        ];
    }
}
