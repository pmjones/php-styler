<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TUseFunctionOpeningBraceTest extends TTestCase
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
                use function Foo\{bar, baz};
                CODE,
                [
                    TPhpOpeningTag::class,
                    TUse::class,
                    TUseFunction::class,
                    TFunctionName::class,
                    TNamespaceSeparator::class,
                    TUseFunctionOpeningBrace::class,
                    TFunctionName::class,
                    TUseGroupComma::class,
                    TFunctionName::class,
                    TUseFunctionClosingBrace::class,
                    TUseEndSemicolon::class,
                ],
            ],
        ];
    }
}
