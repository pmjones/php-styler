<?php
declare(strict_types=1);

namespace PhpStyler\Rule\TokenRule;

use PhpStyler\Format\DeclarationFormat;
use PhpStyler\Rule\LineRule\RemoveTrailingBlankLines;
use PhpStyler\Styler;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class RemoveRepeatedSemicolonsTest extends TestCase
{
    /** @return array<string, array{0: string, 1: string}> */
    public static function provide() : array
    {
        return [
            'duplicate-removed' => [
                <<<'CODE'
                <?php
                $x = 1;;
                CODE,
                <<<'EXPECT'
                <?php
                $x = 1;

                EXPECT,
            ],
            'duplicate-after-property' => [
                <<<'CODE'
                <?php
                $o = new class {
                    public $a;;
                    public $b;
                };
                CODE,
                <<<'EXPECT'
                <?php
                $o = new class {
                    public $a;

                    public $b;
                };

                EXPECT,
            ],
            'duplicate-before-blank-line' => [
                <<<'CODE'
                <?php
                $x = 1;;

                $y = 2;
                CODE,
                <<<'EXPECT'
                <?php
                $x = 1;

                $y = 2;

                EXPECT,
            ],
            'duplicate-after-comment' => [
                <<<'CODE'
                <?php
                $x = 1; // one
                ;
                $y = 2;
                CODE,
                <<<'EXPECT'
                <?php
                $x = 1; // one
                $y = 2;

                EXPECT,
            ],
            'single-kept' => [
                <<<'CODE'
                <?php
                $x = 1;
                CODE,
                <<<'EXPECT'
                <?php
                $x = 1;

                EXPECT,
            ],
            'for-loop-kept' => [
                <<<'CODE'
                <?php
                for (;;) {
                }
                CODE,
                <<<'EXPECT'
                <?php
                for (; ; ) {
                }

                EXPECT,
            ],
            'synthetic-semicolon-after-real-semicolon-kept' => [
                <<<'CODE'
                <?php
                namespace App\Demo;

                use Foo\{Bar, Baz};

                new Bar();
                new Baz();
                CODE,
                <<<'EXPECT'
                <?php
                namespace App\Demo;

                use Foo\Bar;
                use Foo\Baz;

                new Bar();
                new Baz();

                EXPECT,
            ],
        ];
    }

    #[DataProvider('provide')]
    public function test(string $code, string $expect) : void
    {
        $styler = new Styler(
            new DeclarationFormat(rules: [
                ExpandGroupedImports::class,
                RemoveRepeatedSemicolons::class,
                RemoveTrailingBlankLines::class,
            ]),
        );

        $actual = $styler($code);
        $this->assertSame($expect, $actual);
    }
}
