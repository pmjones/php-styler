<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TWhitespaceEolTest extends TTestCase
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
                CODE,
                [
                    TPhpOpeningTag::class,

                    TVariable::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TSemicolon::class,

                ],
                [],
                self::REPORT_WHITESPACE,

            ],
            'blank-line' => [
                "<?php\n\$a = 1;\n\n\$b = 2;\n",
                [
                    TPhpOpeningTag::class,

                    TVariable::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TSemicolon::class,
                    TBlankLine::class,
                    TVariable::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TSemicolon::class,

                ],
                [],
                self::REPORT_WHITESPACE,

            ],
            'blank-line-with-indent' => [
                "<?php\n\$a = 1;\n    \n\$b = 2;\n",
                [
                    TPhpOpeningTag::class,

                    TVariable::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TSemicolon::class,
                    TBlankLine::class,
                    TVariable::class,
                    TAssign::class,
                    TIntegerLiteral::class,
                    TSemicolon::class,

                ],
                [],
                self::REPORT_WHITESPACE,
            ],
            'no-blank-line-before-header-brace' => [
                "<?php\nif (\$a)\n\n{\n    f();\n}\n",
                [
                    TPhpOpeningTag::class,
                    TIf::class,
                    TIfOpeningParen::class,
                    TVariable::class,
                    TIfClosingParen::class,
                    TIfOpeningBrace::class,
                    TFunctionCallName::class,
                    TArgsOpeningParen::class,
                    TArgsClosingParen::class,
                    TSemicolon::class,
                    TIfClosingBrace::class,
                    TBlankLine::class,
                ],
                [],
                self::REPORT_WHITESPACE,
            ],
            'no-blank-line-before-class-brace' => [
                "<?php\nclass A\n\n{\n}\n",
                [
                    TPhpOpeningTag::class,
                    TClass::class,
                    TClassName::class,
                    TClassOpeningBrace::class,
                    TClassClosingBrace::class,
                    TBlankLine::class,
                ],
                [],
                self::REPORT_WHITESPACE,
            ],
            'blank-line-before-block' => [
                "<?php\nf();\n\n{\n    g();\n}\n",
                [
                    TPhpOpeningTag::class,
                    TFunctionCallName::class,
                    TArgsOpeningParen::class,
                    TArgsClosingParen::class,
                    TSemicolon::class,
                    TBlankLine::class,
                    TBlockOpeningBrace::class,
                    TFunctionCallName::class,
                    TArgsOpeningParen::class,
                    TArgsClosingParen::class,
                    TSemicolon::class,
                    TBlockClosingBrace::class,
                ],
                [],
                self::REPORT_WHITESPACE,
            ],
        ];
    }
}
