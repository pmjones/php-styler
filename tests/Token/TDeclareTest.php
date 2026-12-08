<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TDeclareTest extends TTestCase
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
                declare(strict_types=1);
                CODE,
                [
                    TPhpOpeningTag::class,
                    TDeclare::class,
                    TDeclareDirectivesOpeningParen::class,
                    TDeclareDirective::class,
                    TAssignDirective::class,
                    TIntegerLiteral::class,
                    TDeclareDirectivesClosingParen::class,
                    TDeclareEndSemicolon::class,
                ],
                [
                ],
            ],
            'multiple' => [
                <<<'CODE'
                <?php
                declare(strict_types=1, ticks=1);
                CODE,
                [
                    TPhpOpeningTag::class,
                    TDeclare::class,
                    TDeclareDirectivesOpeningParen::class,
                    TDeclareDirective::class,
                    TAssignDirective::class,
                    TIntegerLiteral::class,
                    TDeclareDirectivesComma::class,
                    TDeclareDirective::class,
                    TAssignDirective::class,
                    TIntegerLiteral::class,
                    TDeclareDirectivesClosingParen::class,
                    TDeclareEndSemicolon::class,
                ],
                [
                ],
            ],
            'braced' => [
                <<<'CODE'
                <?php
                declare(strict_types=1)
                {
                }
                CODE,
                [
                    TPhpOpeningTag::class,
                    TDeclare::class,
                    TDeclareDirectivesOpeningParen::class,
                    TDeclareDirective::class,
                    TAssignDirective::class,
                    TIntegerLiteral::class,
                    TDeclareDirectivesClosingParen::class,
                    TDeclareOpeningBrace::class,
                    TDeclareClosingBrace::class,
                ],
            ],
            'alternative' => [
                <<<'CODE'
                <?php
                declare(ticks=1):
                enddeclare;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TDeclare::class,
                    TDeclareDirectivesOpeningParen::class,
                    TDeclareDirective::class,
                    TAssignDirective::class,
                    TIntegerLiteral::class,
                    TDeclareDirectivesClosingParen::class,
                    TDeclareColon::class,
                    TEnddeclare::class,
                    TSemicolon::class,
                ],
            ],
            'braceless' => [
                <<<'CODE'
                <?php
                declare(ticks=1) $a = ($b);
                CODE,
                [
                    TPhpOpeningTag::class,
                    TDeclare::class,
                    TDeclareDirectivesOpeningParen::class,
                    TDeclareDirective::class,
                    TAssignDirective::class,
                    TIntegerLiteral::class,
                    TDeclareDirectivesClosingParen::class,
                    TDeclareOpeningBrace::class,
                    TVariable::class,
                    TAssign::class,
                    TExpressionOpeningParen::class,
                    TVariable::class,
                    TExpressionClosingParen::class,
                    TSemicolon::class,
                    TDeclareClosingBrace::class,
                ],
            ],
            'ended-by-closing-tag' => [
                '<?php declare(ticks=1) ?> x <?php $a = ($b);',
                [
                    TPhpOpeningTagInline::class,
                    TDeclare::class,
                    TDeclareDirectivesOpeningParen::class,
                    TDeclareDirective::class,
                    TAssignDirective::class,
                    TIntegerLiteral::class,
                    TDeclareDirectivesClosingParen::class,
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
            'braceless-compound' => [
                <<<'CODE'
                <?php
                declare(ticks=1) if ($a) {
                }
                $b = ($c);
                CODE,
                [
                    TPhpOpeningTag::class,
                    TDeclare::class,
                    TDeclareDirectivesOpeningParen::class,
                    TDeclareDirective::class,
                    TAssignDirective::class,
                    TIntegerLiteral::class,
                    TDeclareDirectivesClosingParen::class,
                    TDeclareOpeningBrace::class,
                    TIf::class,
                    TIfOpeningParen::class,
                    TVariable::class,
                    TIfClosingParen::class,
                    TIfOpeningBrace::class,
                    TIfClosingBrace::class,
                    TDeclareClosingBrace::class,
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
