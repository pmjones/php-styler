<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TElseEndSemicolonTest extends TTestCase
{
    /**
     * @inheritdoc
     */
    public static function provide() : array
    {
        /** @php-styler-expansive */
        return [
            'else-empty-body' => [
                <<<'CODE'
                <?php
                if ($a) { } else;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TIf::class,
                    TIfOpeningParen::class,
                    TVariable::class,
                    TIfClosingParen::class,
                    TIfOpeningBrace::class,
                    TIfContinuationBrace::class,
                    TElse::class,
                    TElseEndSemicolon::class,
                ],
            ],
        ];
    }
}
