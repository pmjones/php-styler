<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TDoClosingBracelessTest extends TTestCase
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
                do
                    break;
                while (true);
                CODE,
                [
                    TPhpOpeningTag::class,
                    TDo::class,
                    TDoOpeningBrace::class,
                    TBreak::class,
                    TSemicolon::class,
                    TDoContinuationBrace::class,
                    TWhile::class,
                    TWhileOpeningParen::class,
                    TTrue::class,
                    TWhileClosingParen::class,
                    TDoWhileEndSemicolon::class,
                ],
            ],
        ];
    }
}
