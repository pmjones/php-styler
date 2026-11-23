<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TCatchContinuationBraceTest extends TTestCase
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
                try {
                } catch (\Exception $e) {
                } catch (\Error $e) {
                }
                CODE,
                [
                    TPhpOpeningTag::class,
                    TTry::class,
                    TTryOpeningBrace::class,
                    TTryContinuationBrace::class,
                    TCatch::class,
                    TCatchOpeningParen::class,
                    TFullyQualifiedName::class,
                    TVariable::class,
                    TCatchClosingParen::class,
                    TCatchOpeningBrace::class,
                    TCatchContinuationBrace::class,
                    TCatch::class,
                    TCatchOpeningParen::class,
                    TFullyQualifiedName::class,
                    TVariable::class,
                    TCatchClosingParen::class,
                    TCatchOpeningBrace::class,
                    TCatchClosingBrace::class,
                ],
            ],
        ];
    }
}
