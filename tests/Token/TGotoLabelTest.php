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
            'keyword-name' => [
                <<<'CODE'
                <?php
                goto self;
                self:
                null:
                string:
                $foo = 1;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TGoto::class,
                    TGotoLabel::class,
                    TSemicolon::class,
                    TGotoLabel::class,
                    TGotoLabelColon::class,
                    TGotoLabel::class,
                    TGotoLabelColon::class,
                    TGotoLabel::class,
                    TGotoLabelColon::class,
                    TVariable::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TSemicolon::class,
                ],
            ],
            'statement-starts' => [
                <<<'CODE'
                <?php
                function foo()
                {
                    one:
                    two:
                    if ($a):
                        three:
                    endif;
                    switch ($a) {
                        case 1:
                            four:
                    }
                }
                CODE,
                [
                    TPhpOpeningTag::class,
                    TFunction::class,
                    TFunctionName::class,
                    TParamsOpeningParen::class,
                    TParamsClosingParen::class,
                    TFunctionOpeningBrace::class,
                    TGotoLabel::class,
                    TGotoLabelColon::class,
                    TGotoLabel::class,
                    TGotoLabelColon::class,
                    TIf::class,
                    TIfOpeningParen::class,
                    TVariable::class,
                    TIfClosingParen::class,
                    TIfColon::class,
                    TGotoLabel::class,
                    TGotoLabelColon::class,
                    TEndif::class,
                    TSemicolon::class,
                    TSwitch::class,
                    TSwitchOpeningParen::class,
                    TVariable::class,
                    TSwitchClosingParen::class,
                    TSwitchOpeningBrace::class,
                    TCase::class,
                    TIntegerLiteral::class,
                    TCaseColon::class,
                    TGotoLabel::class,
                    TGotoLabelColon::class,
                    TSwitchAfterCaseClosingBrace::class,
                    TFunctionClosingBrace::class,
                ],
            ],
        ];
    }
}
