<?php
declare(strict_types=1);

namespace PhpStyler\Rule\TokenRule;

use PhpStyler\Format\DeclarationFormat;
use PhpStyler\Rule\LineRule\RemoveTrailingBlankLines;
use PhpStyler\Styler;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ConvertFromYodaConditionsTest extends TestCase
{
    /** @return array<string, array{0: string, 1: string}> */
    public static function provide() : array
    {
        return [
            'null-identical' => [
                <<<'CODE'
                <?php
                if (null === $var) {
                }
                CODE,
                <<<'EXPECT'
                <?php
                if ($var === null) {
                }

                EXPECT,
            ],
            'false-not-identical' => [
                <<<'CODE'
                <?php
                if (false !== $var) {
                }
                CODE,
                <<<'EXPECT'
                <?php
                if ($var !== false) {
                }

                EXPECT,
            ],
            'string-equal' => [
                <<<'CODE'
                <?php
                if ('foo' == $var) {
                }
                CODE,
                <<<'EXPECT'
                <?php
                if ($var == 'foo') {
                }

                EXPECT,
            ],
            'integer-not-equal' => [
                <<<'CODE'
                <?php
                if (0 != $var) {
                }
                CODE,
                <<<'EXPECT'
                <?php
                if ($var != 0) {
                }

                EXPECT,
            ],
            'already-non-yoda' => [
                <<<'CODE'
                <?php
                if ($var === null) {
                }
                CODE,
                <<<'EXPECT'
                <?php
                if ($var === null) {
                }

                EXPECT,
            ],
            'both-variables' => [
                <<<'CODE'
                <?php
                if ($a === $b) {
                }
                CODE,
                <<<'EXPECT'
                <?php
                if ($a === $b) {
                }

                EXPECT,
            ],
            'integer-literal' => [
                <<<'CODE'
                <?php
                if (42 === $var) {
                }
                CODE,
                <<<'EXPECT'
                <?php
                if ($var === 42) {
                }

                EXPECT,
            ],
            'unary-prefix-preserved' => [
                <<<'CODE'
                <?php
                if (-1 === $var) {
                }
                CODE,
                <<<'EXPECT'
                <?php
                if ($var === -1) {
                }

                EXPECT,
            ],
            'variable-not-whole-operand' => [
                <<<'CODE'
                <?php
                while (false !== $line = fgets($fp)) {
                }
                $a = null === $foo['bar'];
                $b = null === $foo->bar;
                $c = 0 === $foo + 1;
                CODE,
                <<<'EXPECT'
                <?php
                while (false !== $line = fgets($fp)) {
                }

                $a = null === $foo['bar'];
                $b = null === $foo->bar;
                $c = 0 === $foo + 1;

                EXPECT,
            ],
            'literal-not-whole-operand' => [
                <<<'CODE'
                <?php
                $a = $foo . 'bar' === $baz;
                $b = $foo * 2 === $baz;
                CODE,
                <<<'EXPECT'
                <?php
                $a = $foo . 'bar' === $baz;
                $b = $foo * 2 === $baz;

                EXPECT,
            ],
            'bounded-operands' => [
                <<<'CODE'
                <?php
                $a = null === $foo && 1 == $bar || [2 !== $baz, 3 != $dib];
                CODE,
                <<<'EXPECT'
                <?php
                $a = $foo === null && $bar == 1 || [$baz !== 2, $dib != 3];

                EXPECT,
            ],
            'split-marker-stays-beside-swapped-operator' => [
                <<<'CODE'
                <?php
                if ('user' === $levelOfTheCurrentUserForComparableSettings /* no comparable setting */ || $alpha) {
                }
                CODE,
                <<<'EXPECT'
                <?php

                if (
                    $levelOfTheCurrentUserForComparableSettings
                        === 'user' /* no comparable setting */
                    || $alpha
                ) {
                }

                EXPECT,
            ],
            'comment-stays-after-operator' => [
                <<<'CODE'
                <?php
                if ('x' === /* why */ $var) {
                }
                CODE,
                <<<'EXPECT'
                <?php

                if (
                    $var
                    === /* why */ 'x'
                ) {
                }

                EXPECT,
            ],
        ];
    }

    #[DataProvider('provide')]
    public function test(string $code, string $expect) : void
    {
        $styler = new Styler(
            new DeclarationFormat(rules: [
                ConvertFromYodaConditions::class,
                RemoveTrailingBlankLines::class,
            ]),
        );

        $actual = $styler($code);
        $this->assertSame($expect, $actual);
    }
}
