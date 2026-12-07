<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TOpeningBracketTest extends TTestCase
{
    /**
     * @inheritdoc
     */
    public static function provide() : array
    {
        /** @php-styler-expansive */
        return [
            'array' => [
                <<<'CODE'
                <?php
                $foo = [1, 2];
                CODE,
                [
                    TPhpOpeningTag::class,
                    TVariable::class,
                    TAssign::class,
                    TArrayOpeningBracket::class,
                    TIntegerLiteral::class,
                    TArrayComma::class,
                    TIntegerLiteral::class,
                    TArrayClosingBracket::class,
                    TSemicolon::class,
                ],
            ],
            'element' => [
                <<<'CODE'
                <?php
                $foo = $bar[0];
                CODE,
                [
                    TPhpOpeningTag::class,
                    TVariable::class,
                    TAssign::class,
                    TVariable::class,
                    TArrayElementOpeningBracket::class,
                    TIntegerLiteral::class,
                    TArrayElementClosingBracket::class,
                    TSemicolon::class,
                ],
            ],
            'array-after-block' => [
                <<<'CODE'
                <?php
                if ($a) {
                }
                [$b, $c] = $d;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TIf::class,
                    TIfOpeningParen::class,
                    TVariable::class,
                    TIfClosingParen::class,
                    TIfOpeningBrace::class,
                    TIfClosingBrace::class,
                    TArrayOpeningBracket::class,
                    TVariable::class,
                    TArrayComma::class,
                    TVariable::class,
                    TArrayClosingBracket::class,
                    TAssign::class,
                    TVariable::class,
                    TSemicolon::class,
                ],
            ],
            'element-after-dynamic-member' => [
                <<<'CODE'
                <?php
                $o->{$n}[0];
                CODE,
                [
                    TPhpOpeningTag::class,
                    TVariable::class,
                    TObjectOperator::class,
                    TDynamicMemberOpeningBrace::class,
                    TVariable::class,
                    TDynamicMemberClosingBrace::class,
                    TArrayElementOpeningBracket::class,
                    TIntegerLiteral::class,
                    TArrayElementClosingBracket::class,
                    TSemicolon::class,
                ],
            ],
            'element-after-dynamic-variable' => [
                <<<'CODE'
                <?php
                ${$n}[0];
                CODE,
                [
                    TPhpOpeningTag::class,
                    TDollar::class,
                    TDynamicVariableOpeningBrace::class,
                    TVariable::class,
                    TDynamicVariableClosingBrace::class,
                    TArrayElementOpeningBracket::class,
                    TIntegerLiteral::class,
                    TArrayElementClosingBracket::class,
                    TSemicolon::class,
                ],
            ],
            'element-after-qualified-constant' => [
                <<<'CODE'
                <?php
                $a = Foo\BAR[0];
                $b = \Foo\BAR[1];
                $c = namespace\BAR[2];
                CODE,
                [
                    TPhpOpeningTag::class,
                    TVariable::class,
                    TAssign::class,
                    TQualifiedName::class,
                    TArrayElementOpeningBracket::class,
                    TIntegerLiteral::class,
                    TArrayElementClosingBracket::class,
                    TSemicolon::class,
                    TVariable::class,
                    TAssign::class,
                    TFullyQualifiedName::class,
                    TArrayElementOpeningBracket::class,
                    TIntegerLiteral::class,
                    TArrayElementClosingBracket::class,
                    TSemicolon::class,
                    TVariable::class,
                    TAssign::class,
                    TRelativeName::class,
                    TArrayElementOpeningBracket::class,
                    TIntegerLiteral::class,
                    TArrayElementClosingBracket::class,
                    TSemicolon::class,
                ],
            ],
            'element-after-magic-constant' => [
                <<<'CODE'
                <?php
                $a0 = __CLASS__[0];
                $a1 = __DIR__[0];
                $a2 = __FILE__[0];
                $a3 = __FUNCTION__[0];
                $a4 = __LINE__[0];
                $a5 = __METHOD__[0];
                $a6 = __NAMESPACE__[0];
                $a7 = __TRAIT__[0];
                CODE,
                [
                    TPhpOpeningTag::class,
                    TVariable::class,
                    TAssign::class,
                    TMagicClassConstant::class,
                    TArrayElementOpeningBracket::class,
                    TIntegerLiteral::class,
                    TArrayElementClosingBracket::class,
                    TSemicolon::class,
                    TVariable::class,
                    TAssign::class,
                    TMagicDirConstant::class,
                    TArrayElementOpeningBracket::class,
                    TIntegerLiteral::class,
                    TArrayElementClosingBracket::class,
                    TSemicolon::class,
                    TVariable::class,
                    TAssign::class,
                    TMagicFileConstant::class,
                    TArrayElementOpeningBracket::class,
                    TIntegerLiteral::class,
                    TArrayElementClosingBracket::class,
                    TSemicolon::class,
                    TVariable::class,
                    TAssign::class,
                    TMagicFunctionConstant::class,
                    TArrayElementOpeningBracket::class,
                    TIntegerLiteral::class,
                    TArrayElementClosingBracket::class,
                    TSemicolon::class,
                    TVariable::class,
                    TAssign::class,
                    TMagicLineConstant::class,
                    TArrayElementOpeningBracket::class,
                    TIntegerLiteral::class,
                    TArrayElementClosingBracket::class,
                    TSemicolon::class,
                    TVariable::class,
                    TAssign::class,
                    TMagicMethodConstant::class,
                    TArrayElementOpeningBracket::class,
                    TIntegerLiteral::class,
                    TArrayElementClosingBracket::class,
                    TSemicolon::class,
                    TVariable::class,
                    TAssign::class,
                    TMagicNamespaceConstant::class,
                    TArrayElementOpeningBracket::class,
                    TIntegerLiteral::class,
                    TArrayElementClosingBracket::class,
                    TSemicolon::class,
                    TVariable::class,
                    TAssign::class,
                    TMagicTraitConstant::class,
                    TArrayElementOpeningBracket::class,
                    TIntegerLiteral::class,
                    TArrayElementClosingBracket::class,
                    TSemicolon::class,
                ],
            ],
            'element-after-interpolated-string' => [
                <<<'CODE'
                <?php
                $a = "x$b"[0];
                CODE,
                [
                    TPhpOpeningTag::class,
                    TVariable::class,
                    TAssign::class,
                    TDoubleQuoteOpening::class,
                    TStringFragment::class,
                    TEncapsedVariable::class,
                    TDoubleQuoteClosing::class,
                    TArrayElementOpeningBracket::class,
                    TIntegerLiteral::class,
                    TArrayElementClosingBracket::class,
                    TSemicolon::class,
                ],
            ],
            'element-after-string-literal' => [
                <<<'CODE'
                <?php
                $a = 'abc'[0];
                $b = "abc"[1];
                CODE,
                [
                    TPhpOpeningTag::class,
                    TVariable::class,
                    TAssign::class,
                    TStringLiteral::class,
                    TArrayElementOpeningBracket::class,
                    TIntegerLiteral::class,
                    TArrayElementClosingBracket::class,
                    TSemicolon::class,
                    TVariable::class,
                    TAssign::class,
                    TStringLiteral::class,
                    TArrayElementOpeningBracket::class,
                    TIntegerLiteral::class,
                    TArrayElementClosingBracket::class,
                    TSemicolon::class,
                ],
            ],
        ];
    }
}
