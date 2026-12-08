<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TIfEndSemicolonTest extends TTestCase
{
    /**
     * @inheritdoc
     */
    public static function provide() : array
    {
        /** @php-styler-expansive */
        return [
            'if-empty-body' => [
                <<<'CODE'
                <?php
                if ($a);
                CODE,
                [
                    TPhpOpeningTag::class,
                    TIf::class,
                    TIfOpeningParen::class,
                    TVariable::class,
                    TIfClosingParen::class,
                    TIfEndSemicolon::class,
                ],
            ],
        ];
    }
}
