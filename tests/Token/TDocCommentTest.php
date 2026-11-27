<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Line;
use PHPUnit\Framework\Attributes\DataProvider;

class TDocCommentTest extends TTestCase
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
                /**
                 * Foo
                 */
                $foo = 1;

                /**
                 * Bar
                 */
                $bar = 2;

                CODE,
                [
                    TPhpOpeningTag::class,
                    TDocComment::class,
                    TVariable::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TSemicolon::class,
                    TDocComment::class,
                    TVariable::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TSemicolon::class,
                ],
            ],
            'end-of-file' => [
                <<<'CODE'
                <?php
                /**
                 * Foo
                 */
                CODE,
                [
                    TPhpOpeningTag::class,
                    TDocComment::class,
                ],
            ],
            'oneline-basic' => [
                <<<'CODE'
                <?php
                /** Foo */
                $foo = 1;

                /** Bar */
                $bar = 2;

                CODE,
                [
                    TPhpOpeningTag::class,
                    TDocComment::class,
                    TVariable::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TSemicolon::class,
                    TDocComment::class,
                    TVariable::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TSemicolon::class,
                ],
            ],
            'oneline-own-line-after-arg-comma' => [
                <<<'CODE'
                <?php
                foo(
                    $a,
                    /** @phpstan-ignore argument.type */
                    $b,
                );
                CODE,
                [
                    TPhpOpeningTag::class,
                    TFunctionCallName::class,
                    TArgsOpeningParen::class,
                    TVariable::class,
                    TArgsComma::class,
                    TDocCommentInList::class,
                    TVariable::class,
                    TArgsComma::class,
                    TArgsClosingParen::class,
                    TSemicolon::class,
                ],
            ],
            'oneline-own-line-after-match-arm-comma' => [
                <<<'CODE'
                <?php
                match ($a) {
                    1 => 'one',
                    /** @phpstan-ignore argument.type */
                    default => 'other',
                };
                CODE,
                [
                    TPhpOpeningTag::class,
                    TMatch::class,
                    TMatchOpeningParen::class,
                    TVariable::class,
                    TMatchClosingParen::class,
                    TMatchOpeningBrace::class,
                    TIntegerLiteral::class,
                    TMatchDoubleArrow::class,
                    TStringLiteral::class,
                    TMatchReturnComma::class,
                    TDocCommentInList::class,
                    TDefaultMatch::class,
                    TMatchDoubleArrow::class,
                    TStringLiteral::class,
                    TMatchReturnComma::class,
                    TMatchClosingBrace::class,
                    TSemicolon::class,
                ],
            ],
        ];
    }

    /** @return array<string, array{0: string, 1: int, 2: string}> */
    public static function provideRender() : array
    {
        /** @php-styler-expansive */
        return [
            'reindent-to-1' => [
                "/**\n * Foo.\n * @return void\n */",
                1,
                "/**\n     * Foo.\n     * @return void\n     */",
            ],
            'reindent-to-2' => [
                "/**\n * Foo.\n */",
                2,
                "/**\n         * Foo.\n         */",
            ],
            'reindent-to-0' => [
                "/**\n     * Foo.\n     */",
                0,
                "/**\n * Foo.\n */",
            ],
        ];
    }

    #[DataProvider('provideRender')]
    public function testRender(string $text, int $indent, string $expect) : void
    {
        $token = new TDocComment(T_DOC_COMMENT, $text);
        $line = new Line(indent: $indent);
        $this->assertSame($expect, $token->render($line));
    }
}
