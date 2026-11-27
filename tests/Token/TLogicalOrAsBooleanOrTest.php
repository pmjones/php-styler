<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Format\DeclarationFormat;
use PhpStyler\Rule\LineRule\RemoveTrailingBlankLines;
use PhpStyler\Styler;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class TLogicalOrAsBooleanOrTest extends TestCase
{
    /** @return array<string, array{0: string, 1: string}> */
    public static function provide() : array
    {
        return [
            'or-to-boolean-or' => [
                <<<'CODE'
                <?php
                if ($b or ($c or foo($d, $e or $f))) {
                }
                return $b && $c or $d;
                CODE,
                <<<'EXPECT'
                <?php
                if ($b || ($c || foo($d, $e || $f))) {
                }

                return $b && $c || $d;

                EXPECT,
            ],
            'or-kept-where-precedence-differs' => [
                <<<'CODE'
                <?php
                $a = $b or $c;
                return $b ? $c : $d or $e;
                return $b ?? $c or $d;
                return $b and $c or $d;
                return $b xor $c or $d;
                foo($b or $c) or print $d;
                CODE,
                <<<'EXPECT'
                <?php
                $a = $b or $c;
                return $b ? $c : $d or $e;
                return $b ?? $c or $d;
                return $b and $c or $d;
                return $b xor $c or $d;
                foo($b || $c) or print $d;

                EXPECT,
            ],
            'already-boolean-or' => [
                <<<'CODE'
                <?php
                $a = $b || $c;
                CODE,
                <<<'EXPECT'
                <?php
                $a = $b || $c;

                EXPECT,
            ],
        ];
    }

    public function testConvertsAlongWithAnd() : void
    {
        $styler = new Styler(
            new DeclarationFormat(
                parseAs: [
                    TLogicalAnd::class => TLogicalAndAsBooleanAnd::class,
                    TLogicalOr::class => TLogicalOrAsBooleanOr::class,
                ],
                rules: [RemoveTrailingBlankLines::class],
            ),
        );

        $code = <<<'CODE'
        <?php
        return $b and $c or $d;
        return $b or $c and $d;
        return $b and $c || $d or $e;
        $a = $b and $c or $d;
        CODE;

        $expect = <<<'EXPECT'
        <?php
        return $b && $c || $d;
        return $b || $c && $d;
        return $b and $c || $d or $e;
        $a = $b and $c or $d;

        EXPECT;

        $actual = $styler($code);
        $this->assertSame($expect, $actual);
        $this->assertSame($expect, $styler($actual));
    }

    #[DataProvider('provide')]
    public function test(string $code, string $expect) : void
    {
        $styler = new Styler(
            new DeclarationFormat(
                parseAs: [TLogicalOr::class => TLogicalOrAsBooleanOr::class],
                rules: [RemoveTrailingBlankLines::class],
            ),
        );

        $actual = $styler($code);
        $this->assertSame($expect, $actual);
    }
}
