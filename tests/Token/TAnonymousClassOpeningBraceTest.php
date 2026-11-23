<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TAnonymousClassOpeningBraceTest extends TTestCase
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
                $foo = new class {};
                CODE,
                [
                    TPhpOpeningTag::class,
                    TVariable::class,
                    TAssign::class,
                    TNew::class,
                    TAnonymousClass::class,
                    TAnonymousClassOpeningBrace::class,
                    TAnonymousClassClosingBrace::class,
                    TSemicolon::class,
                ],
            ],
        ];
    }
}
