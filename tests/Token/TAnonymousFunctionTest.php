<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TAnonymousFunctionTest extends TTestCase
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
                function () {
                };
                CODE,
                [
                    TPhpOpeningTag::class,
                    TAnonymousFunction::class,
                    TParamsOpeningParen::class,
                    TParamsClosingParen::class,
                    TAnonymousFunctionOpeningBrace::class,
                    TAnonymousFunctionClosingBrace::class,
                    TSemicolon::class,
                ],
            ],
            'return-string' => [
                <<<'CODE'
                <?php
                function () : Foo {
                };
                CODE,
                [
                    TPhpOpeningTag::class,
                    TAnonymousFunction::class,
                    TParamsOpeningParen::class,
                    TParamsClosingParen::class,
                    TReturnColon::class,
                    TUnqualifiedName::class,
                    TAnonymousFunctionOpeningBrace::class,
                    TAnonymousFunctionClosingBrace::class,
                    TSemicolon::class,
                ],
            ],
            'return-name-qualified' => [
                <<<'CODE'
                <?php
                function () : Foo\Bar {
                };
                CODE,
                [
                    TPhpOpeningTag::class,
                    TAnonymousFunction::class,
                    TParamsOpeningParen::class,
                    TParamsClosingParen::class,
                    TReturnColon::class,
                    TQualifiedName::class,
                    TAnonymousFunctionOpeningBrace::class,
                    TAnonymousFunctionClosingBrace::class,
                    TSemicolon::class,
                ],
            ],
            'return-name-fully-qualified' => [
                <<<'CODE'
                <?php
                function () : \Foo\Bar {
                };
                CODE,
                [
                    TPhpOpeningTag::class,
                    TAnonymousFunction::class,
                    TParamsOpeningParen::class,
                    TParamsClosingParen::class,
                    TReturnColon::class,
                    TFullyQualifiedName::class,
                    TAnonymousFunctionOpeningBrace::class,
                    TAnonymousFunctionClosingBrace::class,
                    TSemicolon::class,
                ],
            ],
            'use' => [
                <<<'CODE'
                <?php
                function () use ($foo) {
                };
                CODE,
                [
                    TPhpOpeningTag::class,
                    TAnonymousFunction::class,
                    TParamsOpeningParen::class,
                    TParamsClosingParen::class,
                    TUseVariables::class,
                    TUseVariablesOpeningParen::class,
                    TVariable::class,
                    TUseVariablesClosingParen::class,
                    TAnonymousFunctionOpeningBrace::class,
                    TAnonymousFunctionClosingBrace::class,
                    TSemicolon::class,
                ],
            ],
            'use-return-string' => [
                <<<'CODE'
                <?php
                function () use ($foo) : Foo {
                };
                CODE,
                [
                    TPhpOpeningTag::class,
                    TAnonymousFunction::class,
                    TParamsOpeningParen::class,
                    TParamsClosingParen::class,
                    TUseVariables::class,
                    TUseVariablesOpeningParen::class,
                    TVariable::class,
                    TUseVariablesClosingParen::class,
                    TReturnColon::class,
                    TUnqualifiedName::class,
                    TAnonymousFunctionOpeningBrace::class,
                    TAnonymousFunctionClosingBrace::class,
                    TSemicolon::class,
                ],
            ],
            'use-return-name-qualified' => [
                <<<'CODE'
                <?php
                function () use ($foo) : Foo\Bar {
                };
                CODE,
                [
                    TPhpOpeningTag::class,
                    TAnonymousFunction::class,
                    TParamsOpeningParen::class,
                    TParamsClosingParen::class,
                    TUseVariables::class,
                    TUseVariablesOpeningParen::class,
                    TVariable::class,
                    TUseVariablesClosingParen::class,
                    TReturnColon::class,
                    TQualifiedName::class,
                    TAnonymousFunctionOpeningBrace::class,
                    TAnonymousFunctionClosingBrace::class,
                    TSemicolon::class,
                ],
            ],
            'use-return-name-fully-qualified' => [
                <<<'CODE'
                <?php
                function () use ($foo) : \Foo\Bar {
                };
                CODE,
                [
                    TPhpOpeningTag::class,
                    TAnonymousFunction::class,
                    TParamsOpeningParen::class,
                    TParamsClosingParen::class,
                    TUseVariables::class,
                    TUseVariablesOpeningParen::class,
                    TVariable::class,
                    TUseVariablesClosingParen::class,
                    TReturnColon::class,
                    TFullyQualifiedName::class,
                    TAnonymousFunctionOpeningBrace::class,
                    TAnonymousFunctionClosingBrace::class,
                    TSemicolon::class,
                ],
            ],
        ];
    }
}
