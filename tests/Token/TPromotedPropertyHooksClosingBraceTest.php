<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PHPUnit\Framework\Attributes\RequiresPhp;

#[RequiresPhp('>=8.4')]
class TPromotedPropertyHooksClosingBraceTest extends TTestCase
{
    /**
     * @inheritdoc
     */
    public static function provide() : array
    {
        /** @php-styler-expansive */
        return [
            'promoted-param' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    public function __construct(public int $x { get => 1; }, $y)
                    {
                    }
                }
                CODE,
                [
                    TPhpOpeningTag::class,
                    TClass::class,
                    TClassName::class,
                    TClassOpeningBrace::class,
                    TPublic::class,
                    TMagicMethod::class,
                    TMagicMethodName::class,
                    TParamsOpeningParen::class,
                    TPublic::class,
                    TInt::class,
                    TVariable::class,
                    TPropertyHooksOpeningBrace::class,
                    TPropertyHookGet::class,
                    TPropertyHookGetDoubleArrow::class,
                    TIntegerLiteral::class,
                    TPropertyHookGetSemicolon::class,
                    TPromotedPropertyHooksClosingBrace::class,
                    TParamsComma::class,
                    TVariable::class,
                    TParamsClosingParen::class,
                    TFunctionOpeningBrace::class,
                    TMagicMethodClosingBrace::class,
                    TClassClosingBrace::class,
                ],
            ],
        ];
    }
}
