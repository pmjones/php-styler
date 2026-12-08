<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Format\PlainFormat;
use PhpStyler\Parser;
use PHPUnit\Framework\Attributes\DataProvider;

class TPhpClosingTagTest extends TTestCase
{
    /**
     * @inheritdoc
     */
    public static function provide() : array
    {
        /** @php-styler-expansive */
        return [
            'close-tag' => [
                <<<'CODE'
                <?php echo 1; ?>
                CODE,
                [
                    TPhpOpeningTagInline::class,
                    TEcho::class,
                    TIntegerLiteral::class,
                    TEchoEndSemicolon::class,
                    TPhpClosingTag::class,
                ],
            ],
            'continues-to-comment-only-block' => [
                <<<'CODE'
                <?php echo 1; ?>
                <?php /* c */
                CODE,
                [
                    TPhpOpeningTagInline::class,
                    TEcho::class,
                    TIntegerLiteral::class,
                    TEchoEndSemicolon::class,
                    TPhpClosingTagContinuation::class,
                    TPhpOpeningTagContinuation::class,
                    TCommentStarredMidStatement::class,
                ],
            ],
            'ends-global-in-block' => [
                <<<'CODE'
                <?php function f() { global $a ?>
                <p>Hi</p>
                <?php }
                CODE,
                [
                    TPhpOpeningTagInline::class,
                    TFunction::class,
                    TFunctionName::class,
                    TParamsOpeningParen::class,
                    TParamsClosingParen::class,
                    TFunctionOpeningBrace::class,
                    TGlobal::class,
                    TVariable::class,
                    TPhpClosingTagContinuation::class,
                    TInlineHtml::class,
                    TPhpOpeningTagContinuation::class,
                    TFunctionClosingBrace::class,
                ],
            ],
            'ends-static-in-block' => [
                <<<'CODE'
                <?php function f() { static $a ?>
                <p>Hi</p>
                <?php }
                CODE,
                [
                    TPhpOpeningTagInline::class,
                    TFunction::class,
                    TFunctionName::class,
                    TParamsOpeningParen::class,
                    TParamsClosingParen::class,
                    TFunctionOpeningBrace::class,
                    TStaticVar::class,
                    TVariable::class,
                    TPhpClosingTagContinuation::class,
                    TInlineHtml::class,
                    TPhpOpeningTagContinuation::class,
                    TFunctionClosingBrace::class,
                ],
            ],
        ];
    }

    /**
     * @return array<string, array{string, ?class-string<AToken>}>
     */
    public static function provideStatementEnd() : array
    {
        return [
            'ends-the-file' => ['<?php echo 1 ?>', TEchoEndSemicolon::class],
            'goes-on' => ["<?php echo 1 ?>\nx", TEchoEndSemicolon::class],
            'ends-a-braceless-body' => [
                "<?php if (\$a) echo 1 ?>\n<?php else echo 2;",
                TEchoEndSemicolon::class,
            ],
            'ends-no-statement' => ['<?php foo(); ?>', null],
        ];
    }

    /**
     * @param ?class-string<AToken> $expect
     */
    #[DataProvider('provideStatementEnd')]
    public function testStandsInForTheStatementEnd(
        string $code,
        ?string $expect,
    ) : void
    {
        $tags = array_values(
            array_filter(
                (new Parser(new PlainFormat()))($code),
                fn ($token) => $token instanceof APhpClosingTag,
            ),
        );

        $this->assertCount(1, $tags);
        $end = $tags[0]->statementEnd;
        $this->assertSame($expect, $end === null ? null : $end::class);
    }
}
