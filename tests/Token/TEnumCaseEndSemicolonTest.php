<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TEnumCaseEndSemicolonTest extends TTestCase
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
                enum Foo { case Bar; }
                CODE,
                [
                    TPhpOpeningTag::class,
                    TEnum::class,
                    TEnumName::class,
                    TEnumOpeningBrace::class,
                    TEnumCase::class,
                    TEnumCaseName::class,
                    TEnumCaseEndSemicolon::class,
                    TEnumClosingBrace::class,
                ],
            ],
            'after-ternary' => [
                <<<'CODE'
                <?php
                enum Foo : int {
                    case Bar = 1 ? 2 : 3;
                    case Baz = 4;
                }
                CODE,
                [
                    TPhpOpeningTag::class,
                    TEnum::class,
                    TEnumName::class,
                    TEnumBackedColon::class,
                    TInt::class,
                    TEnumOpeningBrace::class,
                    TEnumCase::class,
                    TEnumCaseName::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TTernaryQuestion::class,
                    TIntegerLiteral::class,
                    TTernaryColon::class,
                    TIntegerLiteral::class,
                    TEnumCaseEndSemicolon::class,
                    TEnumCase::class,
                    TEnumCaseName::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TEnumCaseEndSemicolon::class,
                    TEnumClosingBrace::class,
                ],
            ],
        ];
    }
}
