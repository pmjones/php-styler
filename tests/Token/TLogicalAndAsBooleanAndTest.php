<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Format\DeclarationFormat;
use PhpStyler\Rule\LineRule\RemoveTrailingBlankLines;
use PhpStyler\Styler;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class TLogicalAndAsBooleanAndTest extends TestCase
{
    /** @return array<string, array{0: string, 1: string}> */
    public static function provide() : array
    {
        return [
            'and-to-boolean-and' => [
                <<<'CODE'
                <?php
                if ($b and ($c and foo($d, $e and $f))) {
                }
                return $b xor $c and $d or $e;
                CODE,
                <<<'EXPECT'
                <?php
                if ($b && ($c && foo($d, $e && $f))) {
                }

                return $b xor $c && $d or $e;

                EXPECT,
            ],
            'and-kept-where-precedence-differs' => [
                <<<'CODE'
                <?php
                $a = $b and $c;
                return $b ? $c : $d and $e;
                return $b ?? $c and $d;
                return $b || $c and $d;
                foo($b and $c) and print $d;
                CODE,
                <<<'EXPECT'
                <?php
                $a = $b and $c;
                return $b ? $c : $d and $e;
                return $b ?? $c and $d;
                return $b || $c and $d;
                foo($b && $c) and print $d;

                EXPECT,
            ],
            'and-kept-after-yield-key-or-string-punctuation' => [
                <<<'CODE'
                <?php
                function g()
                {
                    yield $k => $v and $x;
                }
                $x = "$a;" and $b;
                $x = "$a)" and $b;
                $x = "$a," and $b;
                CODE,
                <<<'EXPECT'
                <?php
                function g()
                {
                    yield $k => $v and $x;
                }

                $x = "{$a};" and $b;
                $x = "{$a})" and $b;
                $x = "{$a}," and $b;

                EXPECT,
            ],
            'already-boolean-and' => [
                <<<'CODE'
                <?php
                $a = $b && $c;
                CODE,
                <<<'EXPECT'
                <?php
                $a = $b && $c;

                EXPECT,
            ],
            'xor-unchanged' => [
                <<<'CODE'
                <?php
                $a = $b xor $c;
                CODE,
                <<<'EXPECT'
                <?php
                $a = $b xor $c;

                EXPECT,
            ],
        ];
    }

    #[DataProvider('provide')]
    public function test(string $code, string $expect) : void
    {
        $styler = new Styler(
            new DeclarationFormat(
                parseAs: [TLogicalAnd::class => TLogicalAndAsBooleanAnd::class],
                rules: [RemoveTrailingBlankLines::class],
            ),
        );

        $actual = $styler($code);
        $this->assertSame($expect, $actual);
    }
}
