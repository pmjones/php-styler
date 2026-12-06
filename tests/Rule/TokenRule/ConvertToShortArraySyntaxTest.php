<?php
declare(strict_types=1);

namespace PhpStyler\Rule\TokenRule;

use PhpStyler\Format\DeclarationFormat;
use PhpStyler\Rule\LineRule\RemoveTrailingBlankLines;
use PhpStyler\Styler;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ConvertToShortArraySyntaxTest extends TestCase
{
    /** @return array<string, array{0: string, 1: string}> */
    public static function provide() : array
    {
        return [
            'array-construct' => [
                <<<'CODE'
                <?php
                $x = array(1, 2);
                CODE,
                <<<'EXPECT'
                <?php
                $x = [1, 2];

                EXPECT,
            ],
            'empty-array' => [
                <<<'CODE'
                <?php
                $x = array();
                CODE,
                <<<'EXPECT'
                <?php
                $x = [];

                EXPECT,
            ],
            'array-typehint-unchanged' => [
                <<<'CODE'
                <?php
                function foo(array $x) {}
                CODE,
                <<<'EXPECT'
                <?php
                function foo(array $x)
                {
                }

                EXPECT,
            ],
            'nested-array' => [
                <<<'CODE'
                <?php
                $x = array(1, array(2, 3));
                CODE,
                <<<'EXPECT'
                <?php
                $x = [1, [2, 3]];

                EXPECT,
            ],
        ];
    }

    /** @return array<string, array{0: string, 1: string}> */
    public static function provideSplit() : array
    {
        return [
            'long-array' => [
                <<<'CODE'
                <?php
                $arr = array($veryLongValueOne, $veryLongValueTwo, $veryLongValueThree);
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
            'long-array-in-interpolation' => [
                <<<'CODE'
                <?php
                $code = "{$this->m(array($veryLongValueOne, $veryLongValueTwo))}";
                CODE,
                <<<'EXPECT'
                <?php
                $code = "{$this->m([$veryLongValueOne, $veryLongValueTwo])}";

                EXPECT,
            ],
            'nested-empty-array-last' => [
                <<<'CODE'
                <?php
                $arr = ['alphaAlphaAlpha' => 1, 'bravoBravoBravo' => array()];
                CODE,
                <<<'EXPECT'
                <?php

                $arr = [
                    'alphaAlphaAlpha' => 1,
                    'bravoBravoBravo' => [],
                ];

                EXPECT,
            ],
            'nested-array-last' => [
                <<<'CODE'
                <?php
                $arr = ['alphaAlphaAlpha' => 1, 'bravoBravoBravo' => array(1)];
                CODE,
                <<<'EXPECT'
                <?php

                $arr = [
                    'alphaAlphaAlpha' => 1,
                    'bravoBravoBravo' => [1],
                ];

                EXPECT,
            ],
        ];
    }

    #[DataProvider('provide')]
    public function test(string $code, string $expect) : void
    {
        $styler = new Styler(
            new DeclarationFormat(rules: [
                ConvertToShortArraySyntax::class,
                RemoveTrailingBlankLines::class,
            ]),
        );

        $actual = $styler($code);
        $this->assertSame($expect, $actual);
    }

    #[DataProvider('provideSplit')]
    public function testSplit(string $code, string $expect) : void
    {
        $styler = new Styler(
            new DeclarationFormat(
                lineLen: 44,
                rules: [
                    ConvertToShortArraySyntax::class,
                    NormalizeTrailingCommas::class,
                    RemoveTrailingBlankLines::class,
                ],
            ),
        );

        $actual = $styler($code);
        $this->assertSame($expect, $actual);
    }
}
