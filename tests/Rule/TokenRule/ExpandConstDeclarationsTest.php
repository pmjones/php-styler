<?php
declare(strict_types=1);

namespace PhpStyler\Rule\TokenRule;

use PhpStyler\Format\DeclarationFormat;
use PhpStyler\Rule\LineRule\RemoveTrailingBlankLines;
use PhpStyler\SkipsNewerSyntax;
use PhpStyler\Styler;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ExpandConstDeclarationsTest extends TestCase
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
                    public const A = 1, B = 2;
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public const A = 1;

                    public const B = 2;
                }

                EXPECT,
            ],
            'comments-between-declarations' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    const
                        A = 1, // a
                        B = 2, # b
                        C = 3, /* c */
                        // about D
                        D = 4,
                        /** doc E */
                        E = 5;
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public const A = 1; // a

                    public const B = 2; # b

                    public const C = 3; /* c */

                    // about D
                    public const D = 4;

                    /** doc E */
                    public const E = 5;
                }

                EXPECT,
            ],
            'comment-in-head' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    const
                        // types
                        A = 1,
                        B = 2;
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public const
                    // types
                    A = 1;

                    public const B = 2;
                }

                EXPECT,
            ],
            'namespace-const' => [
                <<<'CODE'
                <?php
                const A = 1, B = 2;
                CODE,
                <<<'EXPECT'
                <?php
                const A = 1;
                const B = 2;

                EXPECT,
            ],
            'namespace-const-after-closing-tag' => [
                <<<'CODE'
                <?php
                echo 1 ?>
                <?php
                const A = 1, B = 2;
                CODE,
                <<<'EXPECT'
                <?php
                echo 1 ?>
                <?php
                const A = 1;
                const B = 2;

                EXPECT,
            ],
            'namespace-const-after-inline-html' => [
                <<<'CODE'
                <?php
                echo 1 ?>
                <p>html</p>
                <?php const A = 1, B = 2;
                CODE,
                <<<'EXPECT'
                <?php
                echo 1 ?>
                <p>html</p>
                <?php const A = 1;
                const B = 2;

                EXPECT,
            ],
            'class-const-ended-by-closing-tag' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    const A = 1, B = 2 ?>
                <?php
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public const A = 1;

                    public const B = 2 ?>
                <?php
                }

                EXPECT,
            ],
            'namespace-const-ended-by-closing-tag' => [
                <<<'CODE'
                <?php
                const A = 1, B = 2 ?>
                <?php
                echo A;
                CODE,
                <<<'EXPECT'
                <?php
                const A = 1;
                const B = 2 ?>
                <?php
                echo A;

                EXPECT,
            ],
            'namespace-const-ended-by-closing-tag-at-end' => [
                <<<'CODE'
                <?php
                const A = 1, B = 2 ?>
                CODE,
                <<<'EXPECT'
                <?php
                const A = 1;
                const B = 2;

                EXPECT,
            ],
            'single-const' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    public const A = 1;
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public const A = 1;
                }

                EXPECT,
            ],
            'typed-with-attribute-and-docblock' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    /** doc */
                    #[Bar(1)]
                    final public const ?int A = 1, B = 2, C = 3;
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    /** doc */
                    #[Bar(1)]
                    final public const ?int A = 1;

                    #[Bar(1)]
                    final public const ?int B = 2;

                    #[Bar(1)]
                    final public const ?int C = 3;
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
                ExpandConstDeclarations::class,
                InsertPublicVisibility::class,
                RemoveTrailingBlankLines::class,
            ]),
        );

        $actual = $styler($code);
        $this->assertSame($expect, $actual);
    }
}
