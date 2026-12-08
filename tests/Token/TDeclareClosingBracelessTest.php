<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TDeclareClosingBracelessTest extends TTestCase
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
        ];
    }
}
