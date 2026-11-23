<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PHPUnit\Framework\Attributes\RequiresPhp;

#[RequiresPhp('>=8.4')]
class TPropertyHooksOpeningBraceTest extends TTestCase
{
    /**
     * @inheritdoc
     */
    public static function provide() : array
    {
        /** @php-styler-expansive */
        return [
            'get-and-set' => [
                <<<'CODE'
                <?php
                class Foo {
                    public string $bar {
                        get {
                            return $this->bar;
                        }
                        set($value) {
                            $this->bar = $value;
                        }
                    }
                }
                CODE,
                [
                    TPhpOpeningTag::class,
                    TClass::class,
                    TClassName::class,
                    TClassOpeningBrace::class,
                    TPublic::class,
                    TString::class,
                    TVariable::class,
                    TPropertyHooksOpeningBrace::class,
                    TPropertyHookGet::class,
                    TPropertyHookGetOpeningBrace::class,
                    TReturn::class,
                    TVariable::class,
                    TObjectOperator::class,
                    TPropertyAccessName::class,
                    TSemicolon::class,
                    TPropertyHookGetClosingBrace::class,
                    TPropertyHookSet::class,
                    TPropertyHookSetOpeningParen::class,
                    TVariable::class,
                    TPropertyHookSetClosingParen::class,
                    TPropertyHookSetOpeningBrace::class,
                    TVariable::class,
                    TObjectOperator::class,
                    TPropertyAccessName::class,
                    TAssign::class,
                    TVariable::class,
                    TSemicolon::class,
                    TPropertyHookSetClosingBrace::class,
                    TPropertyHooksClosingBrace::class,
                    TClassClosingBrace::class,
                ],
            ],
            'anonymous-class' => [
                <<<'CODE'
                <?php
                $o = new class {
                    public int $x { get => 1; }
                };
                CODE,
                [
                    TPhpOpeningTag::class,
                    TVariable::class,
                    TAssign::class,
                    TNew::class,
                    TAnonymousClass::class,
                    TAnonymousClassOpeningBrace::class,
                    TPublic::class,
                    TInt::class,
                    TVariable::class,
                    TPropertyHooksOpeningBrace::class,
                    TPropertyHookGet::class,
                    TPropertyHookGetDoubleArrow::class,
                    TIntegerLiteral::class,
                    TPropertyHookGetSemicolon::class,
                    TPropertyHooksClosingBrace::class,
                    TAnonymousClassClosingBrace::class,
                    TSemicolon::class,
                ],
            ],
            'after-abstract-method' => [
                <<<'CODE'
                <?php
                abstract class Foo
                {
                    abstract public function f();
                    public int $x { get => 1; }
                }
                CODE,
                [
                    TPhpOpeningTag::class,
                    TAbstract::class,
                    TClass::class,
                    TClassName::class,
                    TClassOpeningBrace::class,
                    TAbstract::class,
                    TPublic::class,
                    TFunction::class,
                    TFunctionName::class,
                    TParamsOpeningParen::class,
                    TParamsClosingParen::class,
                    TAbstractMethodEndSemicolon::class,
                    TPublic::class,
                    TInt::class,
                    TVariable::class,
                    TPropertyHooksOpeningBrace::class,
                    TPropertyHookGet::class,
                    TPropertyHookGetDoubleArrow::class,
                    TIntegerLiteral::class,
                    TPropertyHookGetSemicolon::class,
                    TPropertyHooksClosingBrace::class,
                    TClassClosingBrace::class,
                ],
            ],
        ];
    }
}
