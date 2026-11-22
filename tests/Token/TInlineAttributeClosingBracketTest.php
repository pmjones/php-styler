<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TInlineAttributeClosingBracketTest extends TTestCase
{
    /**
     * @inheritdoc
     */
    public static function provide() : array
    {
        /** @php-styler-expansive */
        return [
            'nullable-type' => [
                <<<'CODE'
                <?php
                function f(#[A] ?B $x)
                {
                }
                CODE,
                [
                    TPhpOpeningTag::class,
                    TFunction::class,
                    TFunctionName::class,
                    TParamsOpeningParen::class,
                    TInlineAttribute::class,
                    TUnqualifiedName::class,
                    TInlineAttributeClosingBracket::class,
                    TNullable::class,
                    TUnqualifiedName::class,
                    TVariable::class,
                    TParamsClosingParen::class,
                    TFunctionOpeningBrace::class,
                    TFunctionClosingBrace::class,
                ],
            ],
            'union-type' => [
                <<<'CODE'
                <?php
                function f(#[A] B|C $x)
                {
                }
                CODE,
                [
                    TPhpOpeningTag::class,
                    TFunction::class,
                    TFunctionName::class,
                    TParamsOpeningParen::class,
                    TInlineAttribute::class,
                    TUnqualifiedName::class,
                    TInlineAttributeClosingBracket::class,
                    TUnqualifiedName::class,
                    TUnion::class,
                    TUnqualifiedName::class,
                    TVariable::class,
                    TParamsClosingParen::class,
                    TFunctionOpeningBrace::class,
                    TFunctionClosingBrace::class,
                ],
            ],
            'intersection-type' => [
                <<<'CODE'
                <?php
                function f(#[A] B&C $x)
                {
                }
                CODE,
                [
                    TPhpOpeningTag::class,
                    TFunction::class,
                    TFunctionName::class,
                    TParamsOpeningParen::class,
                    TInlineAttribute::class,
                    TUnqualifiedName::class,
                    TInlineAttributeClosingBracket::class,
                    TUnqualifiedName::class,
                    TIntersection::class,
                    TUnqualifiedName::class,
                    TVariable::class,
                    TParamsClosingParen::class,
                    TFunctionOpeningBrace::class,
                    TFunctionClosingBrace::class,
                ],
            ],
            'dnf-type' => [
                <<<'CODE'
                <?php
                function f(#[A] (B&C)|null $x)
                {
                }
                CODE,
                [
                    TPhpOpeningTag::class,
                    TFunction::class,
                    TFunctionName::class,
                    TParamsOpeningParen::class,
                    TInlineAttribute::class,
                    TUnqualifiedName::class,
                    TInlineAttributeClosingBracket::class,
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
            'by-ref' => [
                <<<'CODE'
                <?php
                function f(#[A] &$x)
                {
                }
                CODE,
                [
                    TPhpOpeningTag::class,
                    TFunction::class,
                    TFunctionName::class,
                    TParamsOpeningParen::class,
                    TInlineAttribute::class,
                    TUnqualifiedName::class,
                    TInlineAttributeClosingBracket::class,
                    TReference::class,
                    TVariable::class,
                    TParamsClosingParen::class,
                    TFunctionOpeningBrace::class,
                    TFunctionClosingBrace::class,
                ],
            ],
            'by-ref-variadic' => [
                <<<'CODE'
                <?php
                function f(#[A] B &...$x)
                {
                }
                CODE,
                [
                    TPhpOpeningTag::class,
                    TFunction::class,
                    TFunctionName::class,
                    TParamsOpeningParen::class,
                    TInlineAttribute::class,
                    TUnqualifiedName::class,
                    TInlineAttributeClosingBracket::class,
                    TUnqualifiedName::class,
                    TReference::class,
                    TVariadicEllipsis::class,
                    TVariable::class,
                    TParamsClosingParen::class,
                    TFunctionOpeningBrace::class,
                    TFunctionClosingBrace::class,
                ],
            ],
        ];
    }
}
