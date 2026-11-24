<?php
declare(strict_types=1);

namespace PhpStyler\Rule\TokenRule;

use PhpStyler\Format\DeclarationFormat;
use PhpStyler\Format\PlainFormat;
use PhpStyler\Rule\LineRule\RemoveTrailingBlankLines;
use PhpStyler\Styler;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class NormalizeTrailingCommasTest extends TestCase
{
    /** @return array<string, array{0: string, 1: string, 2?: int}> */
    public static function provide() : array
    {
        /** @php-styler-expansive */
        return [
            'trailing-comma-removed-single-line' => [
                <<<'CODE'
                <?php
                foo($a, $b,);
                CODE,
                <<<'EXPECT'
                <?php
                foo($a, $b);

                EXPECT,
            ],

            'comma-after-empty-element-kept' => [
                <<<'CODE'
                <?php
                [$a, , ] = $x;
                list($b, , ) = $y;
                CODE,
                <<<'EXPECT'
                <?php
                [$a,,] = $x;
                [$b,,] = $y;

                EXPECT,
            ],
            'trailing-comma-added-multi-line' => [
                <<<'CODE'
                <?php
                someFunction($veryLongArgumentOne, $veryLongArgumentTwo, $veryLongArgumentThree);
                CODE,
                <<<'EXPECT'
                <?php

                someFunction(
                    $veryLongArgumentOne,
                    $veryLongArgumentTwo,
                    $veryLongArgumentThree,
                );

                EXPECT,
            ],

            'trailing-comma-preserved-multi-line' => [
                <<<'CODE'
                <?php
                someFunc($longArgAlpha, $longArgBravo, $longArgCharlie,);
                CODE,
                <<<'EXPECT'
                <?php

                someFunc(
                    $longArgAlpha,
                    $longArgBravo,
                    $longArgCharlie,
                );

                EXPECT,
            ],

            'trailing-comma-with-comment' => [
                <<<'CODE'
                <?php
                function foo($longParamAlpha, $longParamBravo, $longParamCharlie) // comment
                {
                }
                CODE,
                <<<'EXPECT'
                <?php

                function foo(
                    $longParamAlpha,
                    $longParamBravo,
                    $longParamCharlie,
                ) // comment
                {
                }

                EXPECT,
            ],

            'array-trailing-comma-added' => [
                <<<'CODE'
                <?php
                $arr = [$veryLongValueOne, $veryLongValueTwo, $veryLongValueThree];
                CODE,
                <<<'EXPECT'
                <?php

                $arr = [
                    $veryLongValueOne,
                    $veryLongValueTwo,
                    $veryLongValueThree,
                ];

                EXPECT,
            ],

            'params-trailing-comma-added' => [
                <<<'CODE'
                <?php
                function foo($longParamAlpha, $longParamBravo, $longParamCharlie) {}
                CODE,
                <<<'EXPECT'
                <?php

                function foo(
                    $longParamAlpha,
                    $longParamBravo,
                    $longParamCharlie,
                ) {
                }

                EXPECT,
            ],

            'exit-without-parens-last-element' => [
                <<<'CODE'
                <?php
                $arr = [$veryLongValueOne, $veryLongValueTwo or exit];
                CODE,
                <<<'EXPECT'
                <?php

                $arr = [
                    $veryLongValueOne,
                    $veryLongValueTwo or exit(),
                ];

                EXPECT,
            ],

            'added-comma-splits-like-source-comma' => [
                <<<'CODE'
                <?php
                $k->with(foo(function () {
                    return true;
                }), $this->equalTo(SOME_CONSTANT))->will(new Response());
                CODE,
                <<<'EXPECT'
                <?php

                $k->with(
                    foo(
                        function () {
                            return true;
                        },
                    ),
                    $this->equalTo(SOME_CONSTANT),
                )->will(new Response());

                EXPECT,
            ],
            'empty-construct-no-comma' => [
                <<<'CODE'
                <?php
                foo();
                CODE,
                <<<'EXPECT'
                <?php
                foo();

                EXPECT,
            ],

        ];
    }

    private function assertStyled(
        string $code,
        string $expect,
        int $lineLen = 44,
    ) : void
    {
        $styler = new Styler(
            new DeclarationFormat(
                lineLen: $lineLen,
                rules: [
                    NormalizeTrailingCommas::class,
                    RemoveTrailingBlankLines::class,
                ],
            ),
        );

        $actual = $styler($code);
        $this->assertSame($expect, $actual);
    }

    #[DataProvider('provide')]
    public function test(string $code, string $expect, int $lineLen = 44) : void
    {
        $this->assertStyled($code, $expect, $lineLen);
    }

    public function testArrayConstructCommaAddedOnSplit() : void
    {
        // PlainFormat preserves `array(...)` (no short-array conversion),
        // so NormalizeTrailingCommas calls TArrayConstructOpeningParen::commaClass()
        $styler = new Styler(
            new PlainFormat(
                lineLen: 40,
                rules: [NormalizeTrailingCommas::class => []],
            ),
        );

        $actual = $styler(
            "<?php\n\$x = array(\$firstLongVariable, \$secondLongVariable, \$thirdLongVariable);\n",
        );

        $this->assertStringContainsString(',' . "\n" . ');', $actual);
        $this->assertStringContainsString('array(', $actual);
    }
}
