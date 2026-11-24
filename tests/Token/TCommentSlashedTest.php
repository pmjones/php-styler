<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TCommentSlashedTest extends TTestCase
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
                $foo = 1;
                // bar
                $bar = 1;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TVariable::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TSemicolon::class,
                    TCommentSlashed::class,
                    TVariable::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TSemicolon::class,
                ],
            ],
            'open-tag' => [
                <<<'CODE'
                <?php
                // foo
                CODE,
                [
                    TPhpOpeningTag::class,
                    TCommentSlashed::class,
                ],
            ],
            'after-opener' => [
                <<<'CODE'
                <?php
                foo( // foo
                    $a
                );
                $b = [ // bar
                    1
                ];
                CODE,
                [
                    TPhpOpeningTag::class,
                    TFunctionCallName::class,
                    TArgsOpeningParen::class,
                    TCommentSlashed::class,
                    TVariable::class,
                    TArgsClosingParen::class,
                    TSemicolon::class,
                    TVariable::class,
                    TAssign::class,
                    TArrayOpeningBracket::class,
                    TCommentSlashed::class,
                    TIntegerLiteral::class,
                    TArrayClosingBracket::class,
                    TSemicolon::class,
                ],
            ],
        ];
    }
}
