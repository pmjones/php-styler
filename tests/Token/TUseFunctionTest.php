<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TUseFunctionTest extends TTestCase
{
    /**
     * @inheritdoc
     */
    public static function provide() : array
    {
        /** @php-styler-expansive */
        return [
            'global' => [
                <<<'CODE'
                <?php
                use function foo;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TUse::class,
                    TUseFunction::class,
                    TFunctionName::class,
                    TUseEndSemicolon::class,
                ],
            ],
            'namespaced' => [
                <<<'CODE'
                <?php
                use function Foo\bar;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TUse::class,
                    TUseFunction::class,
                    TQualifiedName::class,
                    TUseEndSemicolon::class,
                ],
            ],
            'string-as' => [
                <<<'CODE'
                <?php
                use function foo as bar;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TUse::class,
                    TUseFunction::class,
                    TFunctionName::class,
                    TUseAs::class,
                    TUseAlias::class,
                    TUseEndSemicolon::class,
                ],
            ],
            'namespaced-as' => [
                <<<'CODE'
                <?php
                use function Foo\bar as baz;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TUse::class,
                    TUseFunction::class,
                    TQualifiedName::class,
                    TUseAs::class,
                    TUseAlias::class,
                    TUseEndSemicolon::class,
                ],
            ],
            'grouped' => [
                <<<'CODE'
                <?php
                use function foo, bar as baz, dib;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TUse::class,
                    TUseFunction::class,
                    TFunctionName::class,
                    TUseComma::class,
                    TFunctionName::class,
                    TUseAs::class,
                    TUseAlias::class,
                    TUseComma::class,
                    TFunctionName::class,
                    TUseEndSemicolon::class,
                ],
            ],
            'prefixed' => [
                <<<'CODE'
                <?php
                use function Foo\Bar\{baz, dib as zim, gir};
                CODE,
                [
                    TPhpOpeningTag::class,
                    TUse::class,
                    TUseFunction::class,
                    TQualifiedName::class,
                    TNamespaceSeparator::class,
                    TUseFunctionOpeningBrace::class,
                    TFunctionName::class,
                    TUseGroupComma::class,
                    TFunctionName::class,
                    TUseAs::class,
                    TUseAlias::class,
                    TUseGroupComma::class,
                    TFunctionName::class,
                    TUseFunctionClosingBrace::class,
                    TUseEndSemicolon::class,
                ],
            ],
            'inline-in-group' => [
                <<<'CODE'
                <?php
                use Foo\{function bar, function baz, Dib};
                CODE,
                [
                    TPhpOpeningTag::class,
                    TUse::class,
                    TUnqualifiedName::class,
                    TNamespaceSeparator::class,
                    TUseOpeningBrace::class,
                    TUseFunction::class,
                    TFunctionName::class,
                    TUseGroupComma::class,
                    TUseFunction::class,
                    TFunctionName::class,
                    TUseGroupComma::class,
                    TUnqualifiedName::class,
                    TUseClosingBrace::class,
                    TUseEndSemicolon::class,
                ],
            ],
        ];
    }
}
