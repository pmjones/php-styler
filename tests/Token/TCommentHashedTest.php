<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TCommentHashedTest extends TTestCase
{
    /**
     * @inheritdoc
     */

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
                # bar
                $bar = 1;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TVariable::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TSemicolon::class,
                    TCommentHashed::class,
                    TVariable::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TSemicolon::class,
                ],
            ],
            'open-tag' => [
                <<<'CODE'
                <?php
                # foo
                CODE,
                [
                    TPhpOpeningTag::class,
                    TCommentHashed::class,
                ],
            ],
            'after-opener' => [
                <<<'CODE'
                <?php
                foo( # foo
                    $a
                );
                $b = [ # bar
                    1
                ];
                CODE,
                [
                    TPhpOpeningTag::class,
                    TFunctionCallName::class,
                    TArgsOpeningParen::class,
                    TCommentHashed::class,
                    TVariable::class,
                    TArgsClosingParen::class,
                    TSemicolon::class,
                    TVariable::class,
                    TAssign::class,
                    TArrayOpeningBracket::class,
                    TCommentHashed::class,
                    TIntegerLiteral::class,
                    TArrayClosingBracket::class,
                    TSemicolon::class,
                ],
            ],
        ];
    }
}
