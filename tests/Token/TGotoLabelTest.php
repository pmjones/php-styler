<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TGotoLabelTest extends TTestCase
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
                goto myLabel;
                myLabel:
                $foo = 1;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TGoto::class,
                    TGotoLabel::class,
                    TSemicolon::class,
                    TGotoLabel::class,
                    TGotoLabelColon::class,
                    TVariable::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TSemicolon::class,
                ],
            ],
            'names-before-other-colons' => [
                <<<'CODE'
                <?php
                switch ($a) {
                    case FOO:
                        $b = $c ? BAR : Baz::DIB;
                        break;
                    case Baz::QUX:
                        here:
                        break;
                }
                CODE,
                [
                    TPhpOpeningTag::class,
                    TSwitch::class,
                    TSwitchOpeningParen::class,
                    TVariable::class,
                    TSwitchClosingParen::class,
                    TSwitchOpeningBrace::class,
                    TCase::class,
                    TUnknownString::class,
                    TCaseColon::class,
                    TVariable::class,
                    TAssign::class,
                    TVariable::class,
                    TTernaryQuestion::class,
                    TUnknownString::class,
                    TTernaryColon::class,
                    TUnqualifiedName::class,
                    TMemberDoubleColon::class,
                    TStaticMemberName::class,
                    TTernaryEndSemicolon::class,
                    TBreak::class,
                    TSemicolon::class,
                    TCaseAfterCase::class,
                    TUnqualifiedName::class,
                    TMemberDoubleColon::class,
                    TStaticMemberName::class,
                    TCaseColon::class,
                    TGotoLabel::class,
                    TGotoLabelColon::class,
                    TBreak::class,
                    TSemicolon::class,
                    TSwitchAfterCaseClosingBrace::class,
                ],
            ],
        ];
    }
}
