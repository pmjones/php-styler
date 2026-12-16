<?php
declare(strict_types=1);

namespace PhpStyler\Rule\TokenRule;

use PhpStyler\Format\DeclarationFormat;
use PhpStyler\Rule\LineRule\RemoveTrailingBlankLines;
use PhpStyler\SkipsNewerSyntax;
use PhpStyler\Styler;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ExpandPropertyDeclarationsTest extends TestCase
{
    use SkipsNewerSyntax;

    /** @return array<string, array{0: string, 1: string}> */
    public static function provide() : array
    {
        return [
            'basic' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    public int $a, $b;
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public int $a;

                    public int $b;
                }

                EXPECT,
            ],
            'comments-in-head-take-their-spacing' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    #[Attr] // c
                    public $c, $d;
                    #[Attr]
                    /** doc */
                    public $e, $f;
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    #[Attr] // c
                    public $c;

                    #[Attr]
                    public $d;

                    #[Attr]
                    /** doc */
                    public $e;

                    #[Attr]
                    public $f;
                }

                EXPECT,
            ],
            'comments-between-declarations' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    public $a = 1, // a
                        // about b
                        $b = 2;
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public $a = 1; // a

                    // about b
                    public $b = 2;
                }

                EXPECT,
            ],
            'untyped' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    public $a, $b;
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public $a;

                    public $b;
                }

                EXPECT,
            ],
            'with-defaults' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    public int $a = 1, $b = 2;
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public int $a = 1;

                    public int $b = 2;
                }

                EXPECT,
            ],
            'union-type' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    public string|int $a, $b;
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public int|string $a;

                    public int|string $b;
                }

                EXPECT,
            ],
            'nullable-type' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    public ?int $a, $b;
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public ?int $a;

                    public ?int $b;
                }

                EXPECT,
            ],
            'property-ended-by-closing-tag' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    public static $a = 1, $b = 2 ?>
                <?php
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public static $a = 1;

                    public static $b = 2 ?>
                <?php
                }

                EXPECT,
            ],
            'static-property-ended-by-closing-tag-stays-static' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    public $c = 3;

                    public static $a = 1, $b = 2 ?>
                <?php
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public static $a = 1;

                    public static $b = 2 ?>
                <?php
                    public $c = 3;
                }

                EXPECT,
            ],
            'single-property' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    public int $a;
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public int $a;
                }

                EXPECT,
            ],
            'dnf-type-with-attribute-and-docblock' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    /** doc */
                    #[Bar(1)]
                    public (A&B)|null $a, $b = null;
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    /** doc */
                    #[Bar(1)]
                    public (A&B)|null $a;

                    #[Bar(1)]
                    public (A&B)|null $b = null;
                }

                EXPECT,
            ],
        ];
    }

    #[DataProvider('provide')]
    public function test(string $code, string $expect) : void
    {
        $this->skipIfNewerSyntax($code);

        $styler = new Styler(
            new DeclarationFormat(rules: [
                ExpandPropertyDeclarations::class,
                InsertPublicVisibility::class,
                RemoveTrailingBlankLines::class,
            ]),
        );

        $actual = $styler($code);
        $this->assertSame($expect, $actual);
    }
}
