<?php
declare(strict_types=1);

namespace PhpStyler\Rule\LineRule;

use PhpStyler\Styler;
use PhpStyler\TestFormat;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class InsertBlankLinesAroundSplitsTest extends TestCase
{
    /** @return array<string, array{0: string, 1: string}> */
    public static function provide() : array
    {
        /** @php-styler-expansive */
        return [
            'split-statement-gets-blank-lines' => [
                <<<'CODE'
                <?php
                $a = 1;
                $b = foo($cccccccccccc, $dddddddddddd, $eeeee);
                $f = 2;
                CODE,
                <<<'EXPECT'
                <?php
                $a = 1;

                $b = foo(
                    $cccccccccccc,
                    $dddddddddddd,
                    $eeeee
                );

                $f = 2;

                EXPECT,
            ],
            'unsplit-statements-get-none' => [
                <<<'CODE'
                <?php
                $a = 1;
                $b = foo($c);
                $f = 2;
                CODE,
                <<<'EXPECT'
                <?php
                $a = 1;
                $b = foo($c);
                $f = 2;

                EXPECT,
            ],
        ];
    }

    #[DataProvider('provide')]
    public function test(string $code, string $expect) : void
    {
        $styler = new Styler(new TestFormat(lineLen: 44));
        $this->assertSame($expect, $styler($code));
    }

    public function testWithoutTheRuleSplitStatementsGetNone() : void
    {
        $format = new TestFormat(lineLen: 44);
        unset($format->rules[InsertBlankLinesAroundSplits::class]);
        $styler = new Styler($format);

        $code = <<<'CODE'
        <?php
        $a = 1;
        $b = foo($cccccccccccc, $dddddddddddd, $eeeee);
        $f = 2;
        CODE;

        $expect = <<<'EXPECT'
        <?php
        $a = 1;
        $b = foo(
            $cccccccccccc,
            $dddddddddddd,
            $eeeee
        );
        $f = 2;

        EXPECT;

        $this->assertSame($expect, $styler($code));
    }
}
