<?php
declare(strict_types=1);

namespace PhpStyler\Rule\LineRule;

use PhpStyler\Format\DeclarationFormat;
use PhpStyler\Styler;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class NormalizeMemberSpacingTest extends TestCase
{
    /** @return array<string, array{0: string, 1: string}> */
    public static function provide() : array
    {
        return [
            'constants-no-blank-line' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    const A = 1;
                    const B = 2;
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
            'properties-no-blank-line' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    public $x;
                    public $y;
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public $x;
                    public $y;
                }

                EXPECT,
            ],
            'methods-keep-blank-line' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    public function bar() {}
                    public function baz() {}
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public function bar()
                    {
                    }

                    public function baz()
                    {
                    }
                }

                EXPECT,
            ],
            'different-types-blank-line' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    const A = 1;
                    public $x;
                    public function bar() {}
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public const A = 1;

                    public $x;

                    public function bar()
                    {
                    }
                }

                EXPECT,
            ],
            'mixed-members-full' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    const A = 1;
                    const B = 2;
                    public $x;
                    public $y;
                    public function bar() {}
                    public function baz() {}
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public const A = 1;
                    public const B = 2;

                    public $x;
                    public $y;

                    public function bar()
                    {
                    }

                    public function baz()
                    {
                    }
                }

                EXPECT,
            ],
            'enum-cases-no-blank-line' => [
                <<<'CODE'
                <?php
                enum Color
                {
                    case Red;
                    case Green;
                    case Blue;
                }
                CODE,
                <<<'EXPECT'
                <?php
                enum Color
                {
                    case Red;
                    case Green;
                    case Blue;
                }

                EXPECT,
            ],
            'constants-remove-extra-blanks' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    public const A = 1;


                    public const B = 2;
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
            'properties-remove-extra-blanks' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    public $x;


                    public $y;
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public $x;
                    public $y;
                }

                EXPECT,
            ],
            'enum-cases-remove-extra-blanks' => [
                <<<'CODE'
                <?php
                enum Color
                {
                    case Red;


                    case Green;
                }
                CODE,
                <<<'EXPECT'
                <?php
                enum Color
                {
                    case Red;
                    case Green;
                }

                EXPECT,
            ],
            'methods-missing-blank-line-inserted' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    public function bar() {}
                    public function baz() {}
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public function bar()
                    {
                    }

                    public function baz()
                    {
                    }
                }

                EXPECT,
            ],
            'magic-methods-blank-line' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    public function __construct() {}
                    public function __destruct() {}
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public function __construct()
                    {
                    }

                    public function __destruct()
                    {
                    }
                }

                EXPECT,
            ],
            'use-trait-no-blank-line' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    use A;
                    use B;
                    use C;
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    use A;
                    use B;
                    use C;
                }

                EXPECT,
            ],
            'empty-class-body-no-op' => [
                <<<'CODE'
                <?php
                class Foo
                {
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                }

                EXPECT,
            ],
            'custom-constants-two-blanks-inserts-missing' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    public const A = 1;
                    public const B = 2;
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
                ['betweenConstants' => 2],
            ],
            'custom-methods-two-blanks-inserts-missing' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    public function bar()
                    {
                    }

                    public function baz()
                    {
                    }
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public function bar()
                    {
                    }


                    public function baz()
                    {
                    }
                }

                EXPECT,
                ['betweenMethods' => 2],
            ],
            'nested-class-leaves-outer-members-in-region' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    public function a()
                    {
                        return new class {
                            public function x()
                            {
                            }

                            public function y()
                            {
                            }
                        };
                    }

                    public function b()
                    {
                    }
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public function a()
                    {
                        return new class {
                            public function x()
                            {
                            }


                            public function y()
                            {
                            }
                        };
                    }


                    public function b()
                    {
                    }
                }

                EXPECT,
                ['betweenMethods' => 2],
            ],
            'later-class-leaves-earlier-region-alone' => [
                <<<'CODE'
                <?php
                class A
                {
                    public function x()
                    {
                    }

                    public function y()
                    {
                    }
                }

                class B
                {
                    public $a;

                    public $b;
                }
                CODE,
                <<<'EXPECT'
                <?php
                class A
                {
                    public function x()
                    {
                    }


                    public function y()
                    {
                    }
                }

                class B
                {
                    public $a;
                    public $b;
                }

                EXPECT,
                ['betweenMethods' => 2],
            ],
            'blank-line-inside-method-body-stays' => [
                <<<'CODE'
                <?php
                class A
                {
                    public function a()
                    {
                    }

                    public function b()
                    {
                        $x = 1;

                        return $x;
                    }
                }
                CODE,
                <<<'EXPECT'
                <?php
                class A
                {
                    public function a()
                    {
                    }

                    public function b()
                    {
                        $x = 1;

                        return $x;
                    }
                }

                EXPECT,
            ],
            'blank-line-inside-property-default-stays' => [
                <<<'CODE'
                <?php
                class A
                {
                    public $p;

                    public $q = [
                        1,

                        2,
                    ];
                }
                CODE,
                <<<'EXPECT'
                <?php
                class A
                {
                    public $p;
                    public $q = [
                        1,

                        2,
                    ];
                }

                EXPECT,
            ],
            'blank-line-after-comment-between-members-goes' => [
                <<<'CODE'
                <?php
                class A
                {
                    public $p;
                    // about q

                    public $q;
                }
                CODE,
                <<<'EXPECT'
                <?php
                class A
                {
                    public $p;
                    // about q
                    public $q;
                }

                EXPECT,
            ],
            'member-with-trailing-comment-counts-its-blanks' => [
                <<<'CODE'
                <?php
                class A
                {
                    public $p; // about p

                    public $q;
                }
                CODE,
                <<<'EXPECT'
                <?php
                class A
                {
                    public $p; // about p
                    public $q;
                }

                EXPECT,
            ],
            'members-ended-by-closing-tags-count-their-blanks' => [
                <<<'CODE'
                <?php
                abstract class A
                {
                    const A = 1 ?>
                <?php

                    const B = 2 ?>
                <?php
                    abstract public function f() ?>
                <?php
                    abstract public function g();
                }
                CODE,
                <<<'EXPECT'
                <?php
                abstract class A
                {
                    public const A = 1 ?>
                <?php
                    public const B = 2 ?>
                <?php
                    abstract public function f() ?>
                <?php

                    abstract public function g();
                }

                EXPECT,
            ],
            'member-ending-on-continuation-line-counts-its-blanks' => [
                <<<'CODE'
                <?php
                class A
                {
                    public $p = $alpha
                        // c
                        . $bravo;


                    public $q;
                }
                CODE,
                <<<'EXPECT'
                <?php
                class A
                {
                    public $p = $alpha
                        // c
                        . $bravo;
                    public $q;
                }

                EXPECT,
            ],
            'single-member-no-op' => [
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
        ];
    }

    /** @param array<string, mixed> $args */
    #[DataProvider('provide')]
    public function test(string $code, string $expect, array $args = []) : void
    {
        $styler = new Styler(
            new DeclarationFormat(rules: [
                NormalizeMemberSpacing::class => $args,
                RemoveTrailingBlankLines::class => [],
            ]),
        );

        $actual = $styler($code);
        $this->assertSame($expect, $actual);
    }

    public function testBlankLineAroundSplitInNestedBody() : void
    {
        $styler = new Styler(
            new DeclarationFormat(rules: [
                InsertBlankLinesAroundSplits::class => [],
                NormalizeMemberSpacing::class => [],
                RemoveTrailingBlankLines::class => [],
            ]),
        );

        $code = <<<'CODE'
            <?php
            class Foo
            {
                public function make()
                {
                    return new class {
                        public function run()
                        {
                            $this->result = $this->compute($argumentNumberOne, $argumentNumberTwo);
                            $i ++;
                        }
                    };
                }
                public const A = 1;
            }
            CODE;

        $expect = <<<'EXPECT'
            <?php
            class Foo
            {
                public const A = 1;

                public function make()
                {
                    return new class {
                        public function run()
                        {
                            $this->result = $this->compute(
                                $argumentNumberOne,
                                $argumentNumberTwo,
                            );

                            $i ++;
                        }
                    };
                }
            }

            EXPECT;

        $this->assertSame($expect, $styler($code));
    }
}
