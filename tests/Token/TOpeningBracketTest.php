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
        ];
    }
}
