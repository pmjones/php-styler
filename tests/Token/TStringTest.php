<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Format\DeclarationFormat;
use PhpStyler\Styler;
use PHPUnit\Framework\Attributes\DataProvider;

class TStringTest extends TTestCase
{
    /**
     * @inheritdoc
     */
    public static function provide() : array
    {
        /** @php-styler-expansive */
        return [
            'true' => [
                <<<'CODE'
                <?php
                true;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TTrue::class,
                    TSemicolon::class,
                ],
            ],
            'false' => [
                <<<'CODE'
                <?php
                false;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TFalse::class,
                    TSemicolon::class,
                ],
            ],
            'null' => [
                <<<'CODE'
                <?php
                null;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TNull::class,
                    TSemicolon::class,
                ],
            ],
            'parent' => [
                <<<'CODE'
                <?php
                parent;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TParent::class,
                    TSemicolon::class,
                ],
            ],
            'string' => [
                <<<'CODE'
                <?php
                function foo(string $bar) {}
                CODE,
                [
                    TPhpOpeningTag::class,
                    TFunction::class,
                    TFunctionName::class,
                    TParamsOpeningParen::class,
                    TString::class,
                    TVariable::class,
                    TParamsClosingParen::class,
                    TFunctionOpeningBrace::class,
                    TFunctionClosingBrace::class,
                ],
            ],
            'builtin-type-member-names' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    use Baz { Baz::Object insteadof Dib; }
                    const BOOL = 1, Null = 2;
                    public function Int() {}
                    public function &Bool() {}
                }
                enum Bar
                {
                    case Float;
                }
                $foo->Mixed;
                $foo?->Void();
                Foo::BOOL;
                Foo::Int();
                foo(Bool: true, Never: false);
                CODE,
                [
                    TPhpOpeningTag::class,
                    TClass::class,
                    TClassName::class,
                    TClassOpeningBrace::class,
                    TUseTrait::class,
                    TUnqualifiedName::class,
                    TUseTraitOpeningBrace::class,
                    TUnqualifiedName::class,
                    TUseTraitDoubleColon::class,
                    TStaticMemberName::class,
                    TInsteadof::class,
                    TUnqualifiedName::class,
                    TSemicolon::class,
                    TUseTraitClosingBrace::class,
                    TConst::class,
                    TConstantName::class,
                    TAssignConst::class,
                    TIntegerLiteral::class,
                    TConstComma::class,
                    TConstantName::class,
                    TAssignConst::class,
                    TIntegerLiteral::class,
                    TConstEndSemicolon::class,
                    TPublic::class,
                    TFunction::class,
                    TFunctionName::class,
                    TParamsOpeningParen::class,
                    TParamsClosingParen::class,
                    TFunctionOpeningBrace::class,
                    TFunctionClosingBrace::class,
                    TPublic::class,
                    TFunction::class,
                    TReference::class,
                    TFunctionName::class,
                    TParamsOpeningParen::class,
                    TParamsClosingParen::class,
                    TFunctionOpeningBrace::class,
                    TFunctionClosingBrace::class,
                    TClassClosingBrace::class,
                    TEnum::class,
                    TEnumName::class,
                    TEnumOpeningBrace::class,
                    TEnumCase::class,
                    TEnumCaseName::class,
                    TEnumCaseEndSemicolon::class,
                    TEnumClosingBrace::class,
                    TVariable::class,
                    TObjectOperator::class,
                    TPropertyAccessName::class,
                    TSemicolon::class,
                    TVariable::class,
                    TNullsafeObjectOperator::class,
                    TMethodCallName::class,
                    TArgsOpeningParen::class,
                    TArgsClosingParen::class,
                    TSemicolon::class,
                    TUnqualifiedName::class,
                    TMemberDoubleColon::class,
                    TStaticMemberName::class,
                    TSemicolon::class,
                    TUnqualifiedName::class,
                    TMemberDoubleColon::class,
                    TStaticMethodCallName::class,
                    TArgsOpeningParen::class,
                    TArgsClosingParen::class,
                    TSemicolon::class,
                    TFunctionCallName::class,
                    TArgsOpeningParen::class,
                    TNamedArgName::class,
                    TNamedArgColon::class,
                    TTrue::class,
                    TArgsComma::class,
                    TNamedArgName::class,
                    TNamedArgColon::class,
                    TFalse::class,
                    TArgsClosingParen::class,
                    TSemicolon::class,
                ],
            ],
        ];
    }

    /** @return array<string, array{0: string}> */
    public static function provideScalarAliasName() : array
    {
        return [
            'integer' => ['Integer'],
            'double' => ['Double'],
            'real' => ['Real'],
            'boolean' => ['Boolean'],
        ];
    }

    #[DataProvider('provideScalarAliasName')]
    public function testScalarAliasNameStaysAClassName(string $name) : void
    {
        $code = <<<CODE
        <?php
        namespace Foo;

        use Bar\\{$name};

        class Baz
        {
            public {$name} \$a;

            public function qux({$name} \$b) : ?{$name}
            {
                return \$b;
            }
        }

        CODE;

        $styler = new Styler(new DeclarationFormat());
        $this->assertSame($code, $styler($code));
    }
}
