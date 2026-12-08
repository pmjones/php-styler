<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TElseifEndSemicolonTest extends TTestCase
{
    /**
     * @inheritdoc
     */
    public static function provide() : array
    {
        /** @php-styler-expansive */
        return [
            'elseif-empty-body' => [
                <<<'CODE'
                <?php
                if ($a) { } elseif ($b);
                CODE,
                [
                    TPhpOpeningTag::class,
                    TIf::class,
                    TIfOpeningParen::class,
                    TVariable::class,
                    TIfClosingParen::class,
                    TIfOpeningBrace::class,
                    TIfContinuationBrace::class,
                    TElseif::class,
                    TElseifOpeningParen::class,
                    TVariable::class,
                    TElseifClosingParen::class,
                    TElseifEndSemicolon::class,
                ],
            ],
        ];
    }
}
