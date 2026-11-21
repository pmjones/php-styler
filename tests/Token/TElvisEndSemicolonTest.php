<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TElvisEndSemicolonTest extends TTestCase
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
                $foo = $bar ?: "baz";
                CODE,
                [
                    TPhpOpeningTag::class,
                    TVariable::class,
                    TAssign::class,
                    TVariable::class,
                    TElvisQuestion::class,
                    TElvisColon::class,
                    TStringLiteral::class,
                    TElvisEndSemicolon::class,
                ],
            ],
            'in-arrow-function' => [
                <<<'CODE'
                <?php
                $foo = fn () => $bar ?: 1;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TVariable::class,
                    TAssign::class,
                    TFn::class,
                    TParamsOpeningParen::class,
                    TParamsClosingParen::class,
                    TFnDoubleArrow::class,
                    TVariable::class,
                    TElvisQuestion::class,
                    TElvisColon::class,
                    TIntegerLiteral::class,
                    TElvisEndSemicolon::class,
                ],
            ],
        ];
    }
}
