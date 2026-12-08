<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TClosingBracelessTest extends TTestCase
{
    /**
     * @inheritdoc
     */
    public static function provide() : array
    {
        /** @php-styler-expansive */
        return [
            'if' => [
                <<<'CODE'
                <?php
                if (true)
                    $foo = 1;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TIf::class,
                    TIfOpeningParen::class,
                    TTrue::class,
                    TIfClosingParen::class,
                    TIfOpeningBrace::class,
                    TVariable::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TSemicolon::class,
                    TIfClosingBrace::class,
                ],
            ],
            'else' => [
                <<<'CODE'
                <?php
                if (true)
                    $foo = 1;
                else
                    $bar = 2;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TIf::class,
                    TIfOpeningParen::class,
                    TTrue::class,
                    TIfClosingParen::class,
                    TIfOpeningBrace::class,
                    TVariable::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TSemicolon::class,
                    TIfContinuationBrace::class,
                    TElse::class,
                    TElseOpeningBrace::class,
                    TVariable::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TSemicolon::class,
                    TElseClosingBrace::class,
                ],
            ],
            'elseif' => [
                <<<'CODE'
                <?php
                if (true)
                    $foo = 1;
                elseif (false)
                    $bar = 2;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TIf::class,
                    TIfOpeningParen::class,
                    TTrue::class,
                    TIfClosingParen::class,
                    TIfOpeningBrace::class,
                    TVariable::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TSemicolon::class,
                    TIfContinuationBrace::class,
                    TElseif::class,
                    TElseifOpeningParen::class,
                    TFalse::class,
                    TElseifClosingParen::class,
                    TElseifOpeningBrace::class,
                    TVariable::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TSemicolon::class,
                    TElseifClosingBrace::class,
                ],
            ],
            'while' => [
                <<<'CODE'
                <?php
                while (true)
                    break;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TWhile::class,
                    TWhileOpeningParen::class,
                    TTrue::class,
                    TWhileClosingParen::class,
                    TWhileOpeningBrace::class,
                    TBreak::class,
                    TSemicolon::class,
                    TWhileClosingBrace::class,
                ],
            ],
            'for' => [
                <<<'CODE'
                <?php
                for ($i = 0; $i < 10; $i++)
                    $foo = 1;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TFor::class,
                    TForOpeningParen::class,
                    TVariable::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TForSemicolon::class,
                    TVariable::class,
                    TSmallerThan::class,
                    TIntegerLiteral::class,
                    TForSemicolon::class,
                    TVariable::class,
                    TPostIncrement::class,
                    TForClosingParen::class,
                    TForOpeningBrace::class,
                    TVariable::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TSemicolon::class,
                    TForClosingBrace::class,
                ],
            ],
            'foreach' => [
                <<<'CODE'
                <?php
                foreach ($foo as $bar)
                    $baz = $bar;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TForeach::class,
                    TForeachOpeningParen::class,
                    TVariable::class,
                    TForeachAs::class,
                    TVariable::class,
                    TForeachClosingParen::class,
                    TForeachOpeningBrace::class,
                    TVariable::class,
                    TAssign::class,
                    TVariable::class,
                    TSemicolon::class,
                    TForeachClosingBrace::class,
                ],
            ],
            'declare' => [
                <<<'CODE'
                <?php
                declare(ticks=1)
                    echo 1;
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
                    TEcho::class,
                    TIntegerLiteral::class,
                    TEchoEndSemicolon::class,
                    TDeclareClosingBrace::class,
                ],
            ],
            'do' => [
                <<<'CODE'
                <?php
                do
                    break;
                while (true);
                CODE,
                [
                    TPhpOpeningTag::class,
                    TDo::class,
                    TDoOpeningBrace::class,
                    TBreak::class,
                    TSemicolon::class,
                    TDoContinuationBrace::class,
                    TWhile::class,
                    TWhileOpeningParen::class,
                    TTrue::class,
                    TWhileClosingParen::class,
                    TDoWhileEndSemicolon::class,
                ],
            ],
            'if-else-same-line' => [
                <<<'CODE'
                <?php
                if ($foo) $bar = 1;
                else $bar = 2;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TIf::class,
                    TIfOpeningParen::class,
                    TVariable::class,
                    TIfClosingParen::class,
                    TIfOpeningBrace::class,
                    TVariable::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TSemicolon::class,
                    TIfContinuationBrace::class,
                    TElse::class,
                    TElseOpeningBrace::class,
                    TVariable::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TSemicolon::class,
                    TElseClosingBrace::class,
                ],
            ],
            'elseif-chain' => [
                <<<'CODE'
                <?php
                if (true)
                    $foo = 1;
                elseif (false)
                    $bar = 2;
                elseif (true)
                    $baz = 3;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TIf::class,
                    TIfOpeningParen::class,
                    TTrue::class,
                    TIfClosingParen::class,
                    TIfOpeningBrace::class,
                    TVariable::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TSemicolon::class,
                    TIfContinuationBrace::class,
                    TElseif::class,
                    TElseifOpeningParen::class,
                    TFalse::class,
                    TElseifClosingParen::class,
                    TElseifOpeningBrace::class,
                    TVariable::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TSemicolon::class,
                    TElseifContinuationBrace::class,
                    TElseif::class,
                    TElseifOpeningParen::class,
                    TTrue::class,
                    TElseifClosingParen::class,
                    TElseifOpeningBrace::class,
                    TVariable::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TSemicolon::class,
                    TElseifClosingBrace::class,
                ],
            ],
        ];
    }
}
