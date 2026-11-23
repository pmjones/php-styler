<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TUseTraitTest extends TTestCase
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
                class Foo
                {
                    use Bar, Baz\Dib, \Gir\Irk;
                }
                CODE,
                [
                    TPhpOpeningTag::class,
                    TClass::class,
                    TClassName::class,
                    TClassOpeningBrace::class,
                    TUseTrait::class,
                    TUnqualifiedName::class,
                    TUseTraitEndSemicolon::class,
                    TUseTrait::class,
                    TQualifiedName::class,
                    TUseTraitEndSemicolon::class,
                    TUseTrait::class,
                    TFullyQualifiedName::class,
                    TUseTraitEndSemicolon::class,
                    TClassClosingBrace::class,
                ],
            ],
            'talker' => [
                <<<'CODE'
                <?php
                class Talker
                {
                    use A, B {
                        B::smallTalk insteadof A;
                        A::bigTalk insteadof B;
                    }
                }
                CODE,
                [
                    TPhpOpeningTag::class,
                    TClass::class,
                    TClassName::class,
                    TClassOpeningBrace::class,
                    TUseTrait::class,
                    TUnqualifiedName::class,
                    TUseTraitComma::class,
                    TUnqualifiedName::class,
                    TUseTraitOpeningBrace::class,
                    TUnqualifiedName::class,
                    TUseTraitDoubleColon::class,
                    TStaticMemberName::class,
                    TInsteadof::class,
                    TUnqualifiedName::class,
                    TSemicolon::class,
                    TUnqualifiedName::class,
                    TUseTraitDoubleColon::class,
                    TStaticMemberName::class,
                    TInsteadof::class,
                    TUnqualifiedName::class,
                    TSemicolon::class,
                    TUseTraitClosingBrace::class,
                    TClassClosingBrace::class,
                ],
            ],
            'aliased-talker' => [
                <<<'CODE'
                <?php
                class Aliased_Talker
                {
                    use A, B {
                        B::smallTalk insteadof A;
                        A::bigTalk insteadof B;
                        B::bigTalk as talk;
                    }
                }
                CODE,
                [
                    TPhpOpeningTag::class,
                    TClass::class,
                    TClassName::class,
                    TClassOpeningBrace::class,
                    TUseTrait::class,
                    TUnqualifiedName::class,
                    TUseTraitComma::class,
                    TUnqualifiedName::class,
                    TUseTraitOpeningBrace::class,
                    TUnqualifiedName::class,
                    TUseTraitDoubleColon::class,
                    TStaticMemberName::class,
                    TInsteadof::class,
                    TUnqualifiedName::class,
                    TSemicolon::class,
                    TUnqualifiedName::class,
                    TUseTraitDoubleColon::class,
                    TStaticMemberName::class,
                    TInsteadof::class,
                    TUnqualifiedName::class,
                    TSemicolon::class,
                    TUnqualifiedName::class,
                    TUseTraitDoubleColon::class,
                    TStaticMemberName::class,
                    TUseTraitAs::class,
                    TTraitAlias::class,
                    TSemicolon::class,
                    TUseTraitClosingBrace::class,
                    TClassClosingBrace::class,
                ],
            ],
            'anonymous-class' => [
                <<<'CODE'
                <?php
                $foo = new class implements Bar {
                    use Baz;
                };
                CODE,
                [
                    TPhpOpeningTag::class,
                    TVariable::class,
                    TAssign::class,
                    TNew::class,
                    TAnonymousClass::class,
                    TImplements::class,
                    TUnqualifiedName::class,
                    TAnonymousClassOpeningBrace::class,
                    TUseTrait::class,
                    TUnqualifiedName::class,
                    TUseTraitEndSemicolon::class,
                    TAnonymousClassClosingBrace::class,
                    TSemicolon::class,
                ],
            ],
        ];
    }
}
