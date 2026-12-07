<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Format\DeclarationFormat;
use PhpStyler\Styler;
use PHPUnit\Framework\Attributes\DataProvider;

class TDocCommentInListTest extends TTestCase
{
    /**
     * @inheritdoc
     */
    public static function provide() : array
    {
        /** @php-styler-expansive */
        return [
            'array-element' => [
                <<<'CODE'
                <?php
                $a = [
                    'x' => 1,
                    /** @var int */
                    'y' => 2,
                ];
                CODE,
                [
                    TPhpOpeningTag::class,
                    TVariable::class,
                    TAssign::class,
                    TArrayOpeningBracket::class,
                    TStringLiteral::class,
                    TArrayDoubleArrow::class,
                    TIntegerLiteral::class,
                    TArrayComma::class,
                    TDocCommentInList::class,
                    TStringLiteral::class,
                    TArrayDoubleArrow::class,
                    TIntegerLiteral::class,
                    TArrayComma::class,
                    TArrayClosingBracket::class,
                    TSemicolon::class,
                ],
            ],
            'match-arm' => [
                <<<'CODE'
                <?php
                $x = match ($a) {
                    1 => 'one',
                    /** @phpstan-ignore argument.type */
                    default => 'other',
                };
                CODE,
                [
                    TPhpOpeningTag::class,
                    TVariable::class,
                    TAssign::class,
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
            'first-match-arm' => [
                <<<'CODE'
                <?php
                $x = match ($a) {
                    /** @var int */
                    1 => 2,
                };
                CODE,
                [
                    TPhpOpeningTag::class,
                    TVariable::class,
                    TAssign::class,
                    TMatch::class,
                    TMatchOpeningParen::class,
                    TVariable::class,
                    TMatchClosingParen::class,
                    TMatchOpeningBrace::class,
                    TDocCommentInList::class,
                    TIntegerLiteral::class,
                    TMatchDoubleArrow::class,
                    TIntegerLiteral::class,
                    TMatchReturnComma::class,
                    TMatchClosingBrace::class,
                    TSemicolon::class,
                ],
            ],
            'after-extends-comma' => [
                <<<'CODE'
                <?php
                interface A extends B,
                    /** @var int */
                    C
                {
                }
                CODE,
                [
                    TPhpOpeningTag::class,
                    TInterface::class,
                    TInterfaceName::class,
                    TExtends::class,
                    TUnqualifiedName::class,
                    TExtendsComma::class,
                    TDocCommentInStatement::class,
                    TUnqualifiedName::class,
                    TInterfaceOpeningBrace::class,
                    TInterfaceClosingBrace::class,
                ],
            ],
            'mid-expression' => [
                <<<'CODE'
                <?php
                foo(
                    $x->bar()
                        /** @todo baz */
                        ->qux(),
                );
                CODE,
                [
                    TPhpOpeningTag::class,
                    TFunctionCallName::class,
                    TArgsOpeningParen::class,
                    TVariable::class,
                    TObjectOperator::class,
                    TMethodCallName::class,
                    TArgsOpeningParen::class,
                    TArgsClosingParen::class,
                    TDocCommentInStatement::class,
                    TObjectOperator::class,
                    TMethodCallName::class,
                    TArgsOpeningParen::class,
                    TArgsClosingParen::class,
                    TArgsComma::class,
                    TArgsClosingParen::class,
                    TSemicolon::class,
                ],
            ],
            'statement-level' => [
                <<<'CODE'
                <?php
                /** @var int */
                $a = 1;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TDocComment::class,
                    TVariable::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TSemicolon::class,
                ],
            ],
        ];
    }

    /** @return array<string, array{0: string, 1: string}> */
    public static function provideStyle() : array
    {
        return [
            'array-element' => [
                <<<'CODE'
                <?php
                $a = [
                    'x' => 1,
                    /** @var int */
                    'y' => 2,
                ];
                CODE,
                <<<'EXPECT'
                <?php

                $a = [
                    'x' => 1,
                    /** @var int */
                    'y' => 2,
                ];

                EXPECT,
            ],
            'first-array-element' => [
                <<<'CODE'
                <?php
                $a = [
                    /** @var int */
                    'x' => 1,
                    'y' => 2,
                ];
                CODE,
                <<<'EXPECT'
                <?php

                $a = [
                    /** @var int */
                    'x' => 1,
                    'y' => 2,
                ];

                EXPECT,
            ],
            'promoted-params' => [
                <<<'CODE'
                <?php
                class A
                {
                    public function __construct(
                        /** The name. */
                        public string $name,
                        /** The age. */
                        public int $age,
                    ) {
                    }
                }
                CODE,
                <<<'EXPECT'
                <?php
                class A
                {
                    public function __construct(
                        /** The name. */
                        public string $name,
                        /** The age. */
                        public int $age,
                    ) {
                    }
                }

                EXPECT,
            ],
            'match-arm' => [
                <<<'CODE'
                <?php
                $x = match ($a) {
                    1 => 'one',
                    /** @phpstan-ignore argument.type */
                    default => 'other',
                };
                CODE,
                <<<'EXPECT'
                <?php
                $x = match ($a) {
                    1 => 'one',
                    /** @phpstan-ignore argument.type */
                    default => 'other',
                };

                EXPECT,
            ],
            'mid-expression-stays-on-its-line' => [
                <<<'CODE'
                <?php
                foo(
                    $x->bar()
                        /** @todo baz */
                        ->qux(),
                );
                CODE,
                <<<'EXPECT'
                <?php

                foo(
                    $x->bar()
                    /** @todo baz */
                    ->qux(),
                );

                EXPECT,
            ],
            'blank-line-from-source-stays' => [
                <<<'CODE'
                <?php
                foo(
                    $x,

                    /** @var int */
                    $y,
                );
                CODE,
                <<<'EXPECT'
                <?php

                foo(
                    $x,

                    /** @var int */
                    $y,
                );

                EXPECT,
            ],
        ];
    }

    #[DataProvider('provideStyle')]
    public function testStyle(string $code, string $expect) : void
    {
        $styler = new Styler(new DeclarationFormat());
        $this->assertSame($expect, $styler($code));
    }
}
