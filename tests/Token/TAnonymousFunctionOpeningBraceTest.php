<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TAnonymousFunctionOpeningBraceTest extends TTestCase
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
                $foo = function () { $bar = 1; };
                CODE,
                [
                    TPhpOpeningTag::class,
                    TVariable::class,
                    TAssign::class,
                    TAnonymousFunction::class,
                    TParamsOpeningParen::class,
                    TParamsClosingParen::class,
                    TAnonymousFunctionOpeningBrace::class,
                    TVariable::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TSemicolon::class,
                    TAnonymousFunctionClosingBrace::class,
                    TSemicolon::class,
                ],
            ],
        ];
    }
}
