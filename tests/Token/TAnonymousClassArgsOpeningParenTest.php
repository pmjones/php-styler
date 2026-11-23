<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TAnonymousClassArgsOpeningParenTest extends TTestCase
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
                $foo = new class(1, 2) {};
                CODE,
                [
                    TPhpOpeningTag::class,
                    TVariable::class,
                    TAssign::class,
                    TNew::class,
                    TAnonymousClass::class,
                    TAnonymousClassArgsOpeningParen::class,
                    TIntegerLiteral::class,
                    TArgsComma::class,
                    TIntegerLiteral::class,
                    TAnonymousClassArgsClosingParen::class,
                    TAnonymousClassOpeningBrace::class,
                    TAnonymousClassClosingBrace::class,
                    TSemicolon::class,
                ],
            ],
        ];
    }
}
