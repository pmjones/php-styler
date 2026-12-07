<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Format\DeclarationFormat;
use PhpStyler\Styler;
use PHPUnit\Framework\Attributes\DataProvider;

class TDocCommentInStatementTest extends TTestCase
{
    /**
     * @inheritdoc
     */
    public static function provide() : array
    {
        /** @php-styler-expansive */
        return [
            'after-assign' => [
                <<<'CODE'
                <?php
                $a =
                    /** @var int */
                    $b;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TVariable::class,
                    TAssign::class,
                    TDocCommentInStatement::class,
                    TVariable::class,
                    TSemicolon::class,
                ],
            ],
            'after-attribute' => [
                <<<'CODE'
                <?php
                class A
                {
                    #[Attr]
                    /** @return void */
                    public function f()
                    {
                    }
                }
                CODE,
                [
                    TPhpOpeningTag::class,
                    TClass::class,
                    TClassName::class,
                    TClassOpeningBrace::class,
                    TAttribute::class,
                    TUnqualifiedName::class,
                    TAttributeClosingBracket::class,
                    TDocCommentInStatement::class,
                    TPublic::class,
                    TFunction::class,
                    TFunctionName::class,
                    TParamsOpeningParen::class,
                    TParamsClosingParen::class,
                    TFunctionOpeningBrace::class,
                    TFunctionClosingBrace::class,
                    TClassClosingBrace::class,
                ],
            ],
            'first-in-block-starts-statement' => [
                <<<'CODE'
                <?php
                function f()
                {
                    /** @var int */
                    $a = 1;
                }
                CODE,
                [
                    TPhpOpeningTag::class,
                    TFunction::class,
                    TFunctionName::class,
                    TParamsOpeningParen::class,
                    TParamsClosingParen::class,
                    TFunctionOpeningBrace::class,
                    TDocComment::class,
                    TVariable::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TSemicolon::class,
                    TFunctionClosingBrace::class,
                ],
            ],
            'after-label-starts-statement' => [
                <<<'CODE'
                <?php
                lbl:
                /** @var int */
                $a = 1;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TGotoLabel::class,
                    TGotoLabelColon::class,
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
            'after-assign' => [
                <<<'CODE'
                <?php
                $a =
                    /** @var int */
                    $b;
                CODE,
                <<<'EXPECT'
                <?php
                $a =
                    /** @var int */
                    $b;

                EXPECT,
            ],
            'after-attribute' => [
                <<<'CODE'
                <?php
                class A
                {
                    #[Attr]
                    /** @return void */
                    public function f()
                    {
                    }
                }
                CODE,
                <<<'EXPECT'
                <?php
                class A
                {
                    #[Attr]
                    /** @return void */
                    public function f()
                    {
                    }
                }

                EXPECT,
            ],
            'in-for-header' => [
                <<<'CODE'
                <?php
                for (
                    /** @var int */
                    $i = 0;
                    $i < 1;
                    $i ++
                ) {
                }
                CODE,
                <<<'EXPECT'
                <?php
                for (
                    /** @var int */
                    $i = 0;
                    $i < 1;
                    $i ++
                ) {
                }

                EXPECT,
            ],
            'after-label-keeps-blank-line' => [
                <<<'CODE'
                <?php
                lbl:
                /** @var int */
                $a = 1;
                CODE,
                <<<'EXPECT'
                <?php
                lbl:

                /** @var int */
                $a = 1;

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
