<?php
declare(strict_types=1);

namespace PhpStyler;

use PhpStyler\Rule\LineRule\RemoveTrailingBlankLines;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ParserBranchesTest extends TestCase
{
    use SkipsNewerSyntax;

    /** @return array<string, array{0: string, 1: string}> */
    public static function provide() : array
    {
        return [
            'if-braceless' => [
                <<<'CODE'
                <?php
                if ($a) echo 'a';
                CODE,
                <<<'EXPECT'
                <?php
                if ($a) {
                    echo 'a';
                }

                EXPECT,
            ],
            'if-else-braceless' => [
                <<<'CODE'
                <?php
                if ($a) echo 'a';
                else echo 'b';
                CODE,
                <<<'EXPECT'
                <?php
                if ($a) {
                    echo 'a';
                } else {
                    echo 'b';
                }

                EXPECT,
            ],
            'if-elseif-braceless' => [
                <<<'CODE'
                <?php
                if ($a) echo 'a';
                elseif ($b) echo 'b';
                else echo 'c';
                CODE,
                <<<'EXPECT'
                <?php
                if ($a) {
                    echo 'a';
                } elseif ($b) {
                    echo 'b';
                } else {
                    echo 'c';
                }

                EXPECT,
            ],
            'for-braceless' => [
                <<<'CODE'
                <?php
                for ($i = 0; $i < 10; $i++) echo $i;
                CODE,
                <<<'EXPECT'
                <?php
                for ($i = 0; $i < 10; $i ++) {
                    echo $i;
                }

                EXPECT,
            ],
            'foreach-braceless' => [
                <<<'CODE'
                <?php
                foreach ($items as $item) echo $item;
                CODE,
                <<<'EXPECT'
                <?php
                foreach ($items as $item) {
                    echo $item;
                }

                EXPECT,
            ],
            'while-braceless' => [
                <<<'CODE'
                <?php
                while ($x < 10) $x++;
                CODE,
                <<<'EXPECT'
                <?php
                while ($x < 10) {
                    $x ++;
                }

                EXPECT,
            ],
            'do-while-braceless' => [
                <<<'CODE'
                <?php
                do $x++; while ($x < 10);
                CODE,
                <<<'EXPECT'
                <?php
                do {
                    $x ++;
                } while ($x < 10);

                EXPECT,
            ],
            'do-while-ended-by-closing-tag' => [
                <<<'CODE'
                <?php
                do { $a++; } while ($b) ?>
                x
                <?php $c = ($d);
                CODE,
                <<<'EXPECT'
                <?php
                do {
                    $a ++;
                } while ($b) ?>
                x
                <?php $c = ($d);

                EXPECT,
            ],
            'braceless-do-while-ended-by-closing-tag-in-braceless-if' => [
                <<<'CODE'
                <?php
                if ($a) do $b++; while ($c) ?>
                x
                <?php $d = ($e);
                CODE,
                <<<'EXPECT'
                <?php
                if ($a) {
                    do {
                        $b ++;
                    } while ($c);
                } ?>
                x
                <?php $d = ($e);

                EXPECT,
            ],
            'while-ended-by-closing-tag' => [
                <<<'CODE'
                <?php
                while ($a) ?>
                x
                <?php $b = ($c);
                CODE,
                <<<'EXPECT'
                <?php
                while ($a) ?>
                x
                <?php $b = ($c);

                EXPECT,
            ],
            'closing-tag-ends-braceless-body-before-other-code' => [
                <<<'CODE'
                <?php
                if ($a) $b = 1 ?>
                <?php $c = ($d);
                CODE,
                <<<'EXPECT'
                <?php
                if ($a) {
                    $b = 1;
                } ?>
                <?php $c = ($d);

                EXPECT,
            ],
            'do-while-braceless-in-braceless-while' => [
                <<<'CODE'
                <?php
                while ($a) do $b++; while ($c);
                $d = ($e);
                CODE,
                <<<'EXPECT'
                <?php
                while ($a) {
                    do {
                        $b ++;
                    } while ($c);
                }

                $d = ($e);

                EXPECT,
            ],
            'do-while-braceless-around-braceless-if' => [
                <<<'CODE'
                <?php
                do if ($a) $b = 1; while ($c);
                CODE,
                <<<'EXPECT'
                <?php
                do {
                    if ($a) {
                        $b = 1;
                    }
                } while ($c);

                EXPECT,
            ],
            'do-while-braceless-in-braceless-if-before-else' => [
                <<<'CODE'
                <?php
                if ($a) do $b++; while ($c); else $d = 1;
                CODE,
                <<<'EXPECT'
                <?php
                if ($a) {
                    do {
                        $b ++;
                    } while ($c);
                } else {
                    $d = 1;
                }

                EXPECT,
            ],
            'nested-braceless-outer-braced-inner-if' => [
                <<<'CODE'
                <?php
                while ($a) if ($b) { echo 'x'; }
                CODE,
                <<<'EXPECT'
                <?php
                while ($a) {
                    if ($b) {
                        echo 'x';
                    }
                }

                EXPECT,
            ],
            'nested-braceless-outer-braced-inner-for' => [
                <<<'CODE'
                <?php
                if ($a) for ($i = 0; $i < 3; $i++) { echo $i; }
                CODE,
                <<<'EXPECT'
                <?php
                if ($a) {
                    for ($i = 0; $i < 3; $i ++) {
                        echo $i;
                    }
                }

                EXPECT,
            ],
            'nested-braceless-outer-braced-inner-foreach' => [
                <<<'CODE'
                <?php
                if ($a) foreach ($items as $item) { echo $item; }
                CODE,
                <<<'EXPECT'
                <?php
                if ($a) {
                    foreach ($items as $item) {
                        echo $item;
                    }
                }

                EXPECT,
            ],
            'nested-braceless-outer-braced-inner-while' => [
                <<<'CODE'
                <?php
                if ($a) while ($b) { echo 'y'; }
                CODE,
                <<<'EXPECT'
                <?php
                if ($a) {
                    while ($b) {
                        echo 'y';
                    }
                }

                EXPECT,
            ],
            'nested-braceless-outer-braced-inner-switch' => [
                <<<'CODE'
                <?php
                if ($a) switch ($b) { case 1: echo 'one'; break; }
                CODE,
                <<<'EXPECT'
                <?php
                if ($a) {
                    switch ($b) {
                        case 1:
                            echo 'one';
                            break;
                    }
                }

                EXPECT,
            ],
            'nested-braceless-outer-braced-inner-else' => [
                <<<'CODE'
                <?php
                if ($a) if ($b) { echo 'yes'; } else { echo 'no'; }
                CODE,
                <<<'EXPECT'
                <?php
                if ($a) {
                    if ($b) {
                        echo 'yes';
                    } else {
                        echo 'no';
                    }
                }

                EXPECT,
            ],
            'nested-braceless-outer-braced-inner-elseif' => [
                <<<'CODE'
                <?php
                if ($a) if ($b) { echo 'b'; } elseif ($c) { echo 'c'; }
                CODE,
                <<<'EXPECT'
                <?php
                if ($a) {
                    if ($b) {
                        echo 'b';
                    } elseif ($c) {
                        echo 'c';
                    }
                }

                EXPECT,
            ],
            'nested-braceless-outer-braced-inner-try-finally' => [
                <<<'CODE'
                <?php
                if ($a) try { echo 'a'; } catch (\Exception $e) { } finally { echo 'b'; }
                CODE,
                <<<'EXPECT'
                <?php
                if ($a) {
                    try {
                        echo 'a';
                    } catch (\Exception $e) {
                    } finally {
                        echo 'b';
                    }
                }

                EXPECT,
            ],
            'nested-braceless-outer-braced-inner-declare' => [
                <<<'CODE'
                <?php
                if ($a) declare(ticks=1) { echo 'a'; }
                CODE,
                <<<'EXPECT'
                <?php
                if ($a) {
                    declare(ticks=1) {
                        echo 'a';
                    }
                }

                EXPECT,
            ],
            'braceless-declare' => [
                <<<'CODE'
                <?php
                declare(ticks=1) $a = ($b);
                $c = ($d);
                CODE,
                <<<'EXPECT'
                <?php
                declare(ticks=1) {
                    $a = ($b);
                }
                $c = ($d);

                EXPECT,
            ],
            'declare-ended-by-closing-tag' => [
                <<<'CODE'
                <?php
                declare(ticks=1) ?>
                x
                <?php $a = ($b);
                CODE,
                <<<'EXPECT'
                <?php
                declare(ticks=1) ?>
                x
                <?php $a = ($b);

                EXPECT,
            ],
            'braceless-declare-in-braceless-declare' => [
                <<<'CODE'
                <?php
                declare(ticks=1) declare(ticks=2) $a = ($b);
                CODE,
                <<<'EXPECT'
                <?php
                declare(ticks=1) {
                    declare(ticks=2) {
                        $a = ($b);
                    }
                }

                EXPECT,
            ],
            'braceless-declare-around-braced-if' => [
                <<<'CODE'
                <?php
                declare(ticks=1) if ($a) { $b = ($c); }
                $d = ($e);
                CODE,
                <<<'EXPECT'
                <?php
                declare(ticks=1) {
                    if ($a) {
                        $b = ($c);
                    }
                }
                $d = ($e);

                EXPECT,
            ],
            'braceless-declare-around-braceless-do' => [
                <<<'CODE'
                <?php
                declare(ticks=1) do $a++; while ($b);
                $c = ($d);
                CODE,
                <<<'EXPECT'
                <?php
                declare(ticks=1) {
                    do {
                        $a ++;
                    } while ($b);
                }
                $c = ($d);

                EXPECT,
            ],
            'braceless-declare-in-braceless-if-before-else' => [
                <<<'CODE'
                <?php
                if ($a) declare(ticks=1) $b = ($c); else $d = ($e);
                CODE,
                <<<'EXPECT'
                <?php
                if ($a) {
                    declare(ticks=1) {
                        $b = ($c);
                    }
                } else {
                    $d = ($e);
                }

                EXPECT,
            ],
            'nested-braceless-outer-empty-switch-body' => [
                <<<'CODE'
                <?php
                if ($a) switch ($b) { }
                CODE,
                <<<'EXPECT'
                <?php
                if ($a) {
                    switch ($b) {
                    }
                }

                EXPECT,
            ],
            'nested-braceless-outer-braced-full-switch' => [
                <<<'CODE'
                <?php
                if ($a) switch ($b) { case 1: break; default: break; }
                CODE,
                <<<'EXPECT'
                <?php
                if ($a) {
                    switch ($b) {
                        case 1:
                            break;
                        default:
                            break;
                    }
                }

                EXPECT,
            ],
            'for-empty-condition-braceless' => [
                <<<'CODE'
                <?php
                for (;;) echo 1;
                CODE,
                <<<'EXPECT'
                <?php
                for (; ; ) {
                    echo 1;
                }

                EXPECT,
            ],
            'if-braceless-arrow-fn-in-ternary-false-branch' => [
                <<<'CODE'
                <?php
                if ($a) $f = $c ? null : fn () => 1;
                $y = 2;
                CODE,
                <<<'EXPECT'
                <?php
                if ($a) {
                    $f = $c ? null : fn () => 1;
                }

                $y = 2;

                EXPECT,
            ],
            'if-braceless-arrow-fn-in-elvis' => [
                <<<'CODE'
                <?php
                if ($a) $f = $c ?: fn () => 1;
                $y = 2;
                CODE,
                <<<'EXPECT'
                <?php
                if ($a) {
                    $f = $c ?: fn () => 1;
                }

                $y = 2;

                EXPECT,
            ],
            'if-braceless-ternary-in-arrow-fn' => [
                <<<'CODE'
                <?php
                if ($a) $f = fn () => $c ? 1 : 2;
                $y = 2;
                CODE,
                <<<'EXPECT'
                <?php
                if ($a) {
                    $f = fn () => $c ? 1 : 2;
                }

                $y = 2;

                EXPECT,
            ],
            'if-else-braceless-arrow-fn-in-ternary-false-branch' => [
                <<<'CODE'
                <?php
                if ($a) $f = $c ? null : fn () => 1;
                else $g = 1;
                $y = 2;
                CODE,
                <<<'EXPECT'
                <?php
                if ($a) {
                    $f = $c ? null : fn () => 1;
                } else {
                    $g = 1;
                }

                $y = 2;

                EXPECT,
            ],
            'php-closing-tag-with-trailing-html' => [
                <<<'CODE'
                <?php
                echo 1;
                ?>trailing html<?php
                echo 2;
                CODE,
                <<<'EXPECT'
                <?php
                echo 1;
                ?>trailing html<?php
                echo 2;

                EXPECT,
            ],
            'match-statement-position' => [
                <<<'CODE'
                <?php
                match ($x) { 1 => 'a', 2 => 'b', default => 'c' };
                CODE,
                <<<'EXPECT'
                <?php
                match ($x) {
                    1 => 'a',
                    2 => 'b',
                    default => 'c'
                };

                EXPECT,
            ],
            'multi-attribute-normalizes-to-separate-lines' => [
                <<<'CODE'
                <?php
                #[A, B, C]
                function foo() {}
                CODE,
                <<<'EXPECT'
                <?php
                #[A]
                #[B]
                #[C]
                function foo()
                {
                }

                EXPECT,
            ],
            'multi-inline-attribute-parameter' => [
                <<<'CODE'
                <?php
                function foo(#[A, B] $bar) {}
                CODE,
                <<<'EXPECT'
                <?php
                function foo(#[A] #[B] $bar)
                {
                }

                EXPECT,
            ],
            'multi-attribute-keeps-name-of-native-function' => [
                <<<'CODE'
                <?php
                #[Foo, Assert(1)]
                function foo() {}
                CODE,
                <<<'EXPECT'
                <?php
                #[Foo]
                #[Assert(1)]
                function foo()
                {
                }

                EXPECT,
            ],
            'multi-inline-attribute-keeps-name-of-native-function' => [
                <<<'CODE'
                <?php
                function foo(#[Foo, Count(1)] $bar) {}
                CODE,
                <<<'EXPECT'
                <?php
                function foo(#[Foo] #[Count(1)] $bar)
                {
                }

                EXPECT,
            ],
            'multi-attribute-comment-after-comma-stays-on-its-line' => [
                <<<'CODE'
                <?php
                #[A, // c
                    B]
                function foo() {}
                CODE,
                <<<'EXPECT'
                <?php
                #[A] // c
                #[B]
                function foo()
                {
                }

                EXPECT,
            ],
            'multi-attribute-comments-after-each-comma' => [
                <<<'CODE'
                <?php
                #[A, // c
                    B, // d
                    C]
                function foo() {}
                CODE,
                <<<'EXPECT'
                <?php
                #[A] // c
                #[B] // d
                #[C]
                function foo()
                {
                }

                EXPECT,
            ],
            'multi-attribute-block-comment-ending-line-after-comma' => [
                <<<'CODE'
                <?php
                #[A, /* c */
                    B]
                function foo() {}
                CODE,
                <<<'EXPECT'
                <?php
                #[A] /* c */
                #[B]
                function foo()
                {
                }

                EXPECT,
            ],
            'multi-inline-attribute-comment-after-comma-stays-on-its-line' => [
                <<<'CODE'
                <?php
                function foo(#[A, // c
                    B] $bar) {}
                CODE,
                <<<'EXPECT'
                <?php

                function foo(
                    #[A] // c
                    #[B]
                    $bar
                )
                {
                }

                EXPECT,
            ],
            'multi-inline-attribute-block-comment-ending-line-after-comma' => [
                <<<'CODE'
                <?php
                function foo(#[A, /* c */
                    B] $bar) {}
                CODE,
                <<<'EXPECT'
                <?php

                function foo(
                    #[A] /* c */
                    #[B]
                    $bar
                )
                {
                }

                EXPECT,
            ],
            'multi-attribute-own-line-comment-goes-between' => [
                <<<'CODE'
                <?php
                #[A,
                    // c
                    B]
                function foo() {}
                CODE,
                <<<'EXPECT'
                <?php
                #[A]
                // c
                #[B]
                function foo()
                {
                }

                EXPECT,
            ],
            'multi-attribute-own-line-docblock-goes-between' => [
                <<<'CODE'
                <?php
                #[A,
                    /** d */
                    B]
                function foo() {}
                CODE,
                <<<'EXPECT'
                <?php
                #[A]
                /** d */
                #[B]
                function foo()
                {
                }

                EXPECT,
            ],
            'multi-attribute-comment-after-comma-and-own-line' => [
                <<<'CODE'
                <?php
                #[A, // c
                    // d
                    B]
                function foo() {}
                CODE,
                <<<'EXPECT'
                <?php
                #[A] // c
                // d
                #[B]
                function foo()
                {
                }

                EXPECT,
            ],
            'multi-attribute-own-line-comment-keeps-blank-lines' => [
                <<<'CODE'
                <?php
                #[A,

                    // c

                    B]
                function foo() {}
                CODE,
                <<<'EXPECT'
                <?php
                #[A]

                // c

                #[B]
                function foo()
                {
                }

                EXPECT,
            ],
            'multi-attribute-mid-line-comment-goes-between' => [
                <<<'CODE'
                <?php
                #[A, /* c */ B]
                function foo() {}
                CODE,
                <<<'EXPECT'
                <?php
                #[A]
                /* c */ #[B]
                function foo()
                {
                }

                EXPECT,
            ],
            'multi-inline-attribute-own-line-comment-goes-between' => [
                <<<'CODE'
                <?php
                function foo(#[A,
                    // c
                    B] $bar) {}
                CODE,
                <<<'EXPECT'
                <?php

                function foo(
                    #[A]
                    // c
                    #[B] $bar
                )
                {
                }

                EXPECT,
            ],
            'multi-inline-attribute-comment-after-comma-and-own-line' => [
                <<<'CODE'
                <?php
                function foo(#[A, // c
                    // d
                    B] $bar) {}
                CODE,
                <<<'EXPECT'
                <?php

                function foo(
                    #[A] // c
                    // d
                    #[B] $bar
                )
                {
                }

                EXPECT,
            ],
            'multi-inline-attribute-mid-line-comment-goes-between' => [
                <<<'CODE'
                <?php
                function foo(#[A, /* c */ B] $bar) {}
                CODE,
                <<<'EXPECT'
                <?php

                function foo(
                    #[A] /* c */
                    #[B]
                    $bar
                )
                {
                }

                EXPECT,
            ],
            'multi-attribute-trailing-comma-before-line-comment' => [
                <<<'CODE'
                <?php
                #[A, // c
                ]
                function foo() {}
                CODE,
                <<<'EXPECT'
                <?php

                #[A // c
                    ]
                function foo()
                {
                }

                EXPECT,
            ],
            'multi-attribute-trailing-comma-before-block-comment' => [
                <<<'CODE'
                <?php
                #[A, /* c */]
                function foo() {}
                CODE,
                <<<'EXPECT'
                <?php
                #[A /* c */]
                function foo()
                {
                }

                EXPECT,
            ],
            'multi-inline-attribute-trailing-comma-before-line-comment' => [
                <<<'CODE'
                <?php
                function foo(#[A, // c
                ] $bar) {}
                CODE,
                <<<'EXPECT'
                <?php

                function foo(
                    #[A // c
                        ]
                    $bar
                )
                {
                }

                EXPECT,
            ],
            'multi-trait-use-comment-after-comma' => [
                <<<'CODE'
                <?php
                class C {
                    use A, // c
                        B;
                }
                CODE,
                <<<'EXPECT'
                <?php
                class C
                {
                    use A; // c

                    use B;
                }

                EXPECT,
            ],
            'multi-trait-use-own-line-comment-goes-between' => [
                <<<'CODE'
                <?php
                class C {
                    use A,
                        // c
                        B;
                }
                CODE,
                <<<'EXPECT'
                <?php
                class C
                {
                    use A;

                    // c
                    use B;
                }

                EXPECT,
            ],
            'multi-trait-use-mid-line-comment-goes-between' => [
                <<<'CODE'
                <?php
                class C {
                    use A, /* c */ B;
                }
                CODE,
                <<<'EXPECT'
                <?php
                class C
                {
                    use A;

                    /* c */ use B;
                }

                EXPECT,
            ],
            'trailing-inline-comment-doc' => [
                <<<'CODE'
                <?php
                if ($x) { echo 1; } /** trail */
                $y = 2;
                CODE,
                <<<'EXPECT'
                <?php
                if ($x) {
                    echo 1;
                } /** trail */

                $y = 2;

                EXPECT,
            ],
            'trailing-inline-comment-slash' => [
                <<<'CODE'
                <?php
                if ($x) { echo 1; } // trail
                $y = 2;
                CODE,
                <<<'EXPECT'
                <?php
                if ($x) {
                    echo 1;
                } // trail

                $y = 2;

                EXPECT,
            ],
            'trailing-inline-comment-hash' => [
                <<<'CODE'
                <?php
                if ($x) { echo 1; } # trail
                $y = 2;
                CODE,
                <<<'EXPECT'
                <?php
                if ($x) {
                    echo 1;
                } # trail

                $y = 2;

                EXPECT,
            ],
            'class-brace-then-doc-comment' => [
                <<<'CODE'
                <?php
                class Foo { /** doc */
                public $x = 1;
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    /** doc */
                    public $x = 1;
                }

                EXPECT,
            ],
            'class-brace-then-slashed-comment' => [
                <<<'CODE'
                <?php
                class Foo { // slash
                public $x = 1;
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    // slash
                    public $x = 1;
                }

                EXPECT,
            ],
            'class-brace-then-hashed-comment' => [
                <<<'CODE'
                <?php
                class Foo { # hash
                public $x = 1;
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    # hash
                    public $x = 1;
                }

                EXPECT,
            ],
            'function-brace-then-slashed-comment' => [
                <<<'CODE'
                <?php
                function foo(): ?string { // slash
                return null;
                }
                CODE,
                <<<'EXPECT'
                <?php
                function foo() : ?string
                {
                    // slash
                    return null;
                }

                EXPECT,
            ],
            'same-line-brace-then-slashed-comment' => [
                <<<'CODE'
                <?php
                if ($x) { // slash
                $y = 1;
                }
                CODE,
                <<<'EXPECT'
                <?php
                if ($x) { // slash
                    $y = 1;
                }

                EXPECT,
            ],
            'blank-line-before-doc-comment' => [
                <<<'CODE'
                <?php

                /** doc */
                $x = 1;
                CODE,
                <<<'EXPECT'
                <?php

                /** doc */
                $x = 1;

                EXPECT,
            ],
            'blank-line-before-slashed-comment' => [
                <<<'CODE'
                <?php

                // comment
                $x = 1;
                CODE,
                <<<'EXPECT'
                <?php

                // comment
                $x = 1;

                EXPECT,
            ],
            'blank-line-before-hashed-comment' => [
                <<<'CODE'
                <?php

                # comment
                $x = 1;
                CODE,
                <<<'EXPECT'
                <?php

                # comment
                $x = 1;

                EXPECT,
            ],
            'function-named-new' => [
                <<<'CODE'
                <?php
                class Foo {
                    public function new() : self {}
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public function new() : self
                    {
                    }
                }

                EXPECT,
            ],
            'function-named-print' => [
                <<<'CODE'
                <?php
                class Foo {
                    public function print() : void {}
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public function print() : void
                    {
                    }
                }

                EXPECT,
            ],
            'static-function-named-print' => [
                <<<'CODE'
                <?php
                class Foo {
                    public static function print() : void {}
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public static function print() : void
                    {
                    }
                }

                EXPECT,
            ],
            'abstract-magic-method-with-member-spacing' => [
                <<<'CODE'
                <?php
                abstract class Foo {
                    public string $x = '';
                    abstract public function __toString() : string;
                }
                CODE,
                <<<'EXPECT'
                <?php
                abstract class Foo
                {
                    public string $x = '';

                    abstract public function __toString() : string;
                }

                EXPECT,
            ],
            'property-hooks-with-member-spacing' => [
                <<<'CODE'
                <?php
                class Foo {
                    public string $x = '';
                    public string $y { get => $this->x; set => $this->x = $value; }
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public string $x = '';

                    public string $y {
                        get => $this->x;
                        set => $this->x = $value;
                    }
                }

                EXPECT,
            ],
            'abstract-property-hooks-with-member-spacing' => [
                <<<'CODE'
                <?php
                abstract class Foo {
                    public string $x = '';
                    abstract public string $y { get; set; }
                }
                CODE,
                <<<'EXPECT'
                <?php
                abstract class Foo
                {
                    public string $x = '';

                    abstract public string $y { get; set; }
                }

                EXPECT,
            ],
            'inline-attribute-splits-to-own-lines' => [
                <<<'CODE'
                <?php
                function foo(#[ReallyLongFooAttributeName, ReallyLongBarAttributeName, AnotherLongOneHere] $someReallyLongParamName) {}
                CODE,
                <<<'EXPECT'
                <?php

                function foo(
                    #[ReallyLongFooAttributeName]
                    #[ReallyLongBarAttributeName]
                    #[AnotherLongOneHere]
                    $someReallyLongParamName
                )
                {
                }

                EXPECT,
            ],
            'multi-inline-attribute-long-split' => [
                <<<'CODE'
                <?php
                function verylongFunctionName(#[Foo, Bar] int $firstparameterVeryLong, #[Baz] string $second) {}
                CODE,
                <<<'EXPECT'
                <?php

                function verylongFunctionName(
                    #[Foo] #[Bar] int $firstparameterVeryLong,
                    #[Baz] string $second
                )
                {
                }

                EXPECT,
            ],
            'trailing-comma-in-attribute-list' => [
                <<<'CODE'
                <?php
                #[A, B,]
                function foo() {}
                CODE,
                <<<'EXPECT'
                <?php
                #[A]
                #[B]
                function foo()
                {
                }

                EXPECT,
            ],
            'function-name-new-returns-by-reference' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    public function &new() : self
                    {
                        return $this;
                    }
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public function &new() : self
                    {
                        return $this;
                    }
                }

                EXPECT,
            ],
            'function-name-print-returns-by-reference' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    public function &print() : self
                    {
                        return $this;
                    }
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public function &print() : self
                    {
                        return $this;
                    }
                }

                EXPECT,
            ],
            'space-kept-after-opening-tag' => [
                "<?php ; ?>\n<p>x</p>\n",
                "<?php ; ?>\n<p>x</p>\n",
            ],
            'signs-kept-apart' => [
                <<<'CODE'
                <?php
                $a = - -$b;
                $a = + +$b;
                CODE,
                <<<'EXPECT'
                <?php
                $a = - -$b;
                $a = + +$b;

                EXPECT,
            ],
            'empty-if-body' => [
                <<<'CODE'
                <?php
                if ($a);
                $z = ($y);
                CODE,
                <<<'EXPECT'
                <?php
                if ($a);

                $z = ($y);

                EXPECT,
            ],
            'empty-else-body' => [
                <<<'CODE'
                <?php
                if ($a) $b = 1; else;
                $z = ($y);
                CODE,
                <<<'EXPECT'
                <?php
                if ($a) {
                    $b = 1;
                } else;

                $z = ($y);

                EXPECT,
            ],
            'empty-elseif-body' => [
                <<<'CODE'
                <?php
                if ($a) $b = 1; elseif ($c);
                $z = ($y);
                CODE,
                <<<'EXPECT'
                <?php
                if ($a) {
                    $b = 1;
                } elseif ($c);

                $z = ($y);

                EXPECT,
            ],
            'empty-if-body-in-braceless-body' => [
                <<<'CODE'
                <?php
                if ($q) if ($a);
                $z = ($y);
                CODE,
                <<<'EXPECT'
                <?php
                if ($q) {
                    if ($a);
                }

                $z = ($y);

                EXPECT,
            ],
            'empty-if-body-before-block' => [
                <<<'CODE'
                <?php
                if ($a); { $b = 1; }
                CODE,
                <<<'EXPECT'
                <?php
                if ($a);

                {
                    $b = 1;
                }

                EXPECT,
            ],
            'empty-for-body-at-closing-tag' => [
                <<<'CODE'
                <?php
                for (;;) ?>x<?php $z = ($y);
                CODE,
                <<<'EXPECT'
                <?php
                for (; ; ) ?>x<?php $z = ($y);

                EXPECT,
            ],
            'empty-for-body-at-closing-tag-in-braceless-body' => [
                <<<'CODE'
                <?php
                if ($a) for (;;) ?>x<?php $z = ($y);
                CODE,
                <<<'EXPECT'
                <?php
                if ($a) {
                    for (; ; );
                } ?>x<?php $z = ($y);

                EXPECT,
            ],
            'empty-if-body-at-closing-tag' => [
                <<<'CODE'
                <?php
                if ($a) ?>x<?php $z = ($y);
                CODE,
                <<<'EXPECT'
                <?php
                if ($a) ?>x<?php $z = ($y);

                EXPECT,
            ],
            'empty-if-body-before-else' => [
                <<<'CODE'
                <?php
                if ($a); else $b = 1;
                CODE,
                <<<'EXPECT'
                <?php
                if ($a) {
                    ;
                } else {
                    $b = 1;
                }

                EXPECT,
            ],
            'empty-if-body-before-elseif' => [
                <<<'CODE'
                <?php
                if ($a); elseif ($c) $b = 1;
                CODE,
                <<<'EXPECT'
                <?php
                if ($a) {
                    ;
                } elseif ($c) {
                    $b = 1;
                }

                EXPECT,
            ],
            'empty-elseif-body-before-else' => [
                <<<'CODE'
                <?php
                if ($a) $b = 1; elseif ($c); else $d = 1;
                CODE,
                <<<'EXPECT'
                <?php
                if ($a) {
                    $b = 1;
                } elseif ($c) {
                    ;
                } else {
                    $d = 1;
                }

                EXPECT,
            ],
            'empty-do-body' => [
                <<<'CODE'
                <?php
                do; while ($a);
                CODE,
                <<<'EXPECT'
                <?php
                do {
                    ;
                } while ($a);

                EXPECT,
            ],
            'empty-if-body-at-closing-tag-before-else' => [
                <<<'CODE'
                <?php
                if ($a) ?>
                <?php else $b = 1;
                CODE,
                <<<'EXPECT'
                <?php
                if ($a) { ?>
                <?php } else {
                    $b = 1;
                }

                EXPECT,
            ],
            'empty-inner-if-body-before-else-in-alternative-if' => [
                <<<'CODE'
                <?php
                if ($x): if ($a); else $b = 1; endif;
                CODE,
                <<<'EXPECT'
                <?php
                if ($x):
                    if ($a) {
                        ;
                    } else {
                        $b = 1;
                    }

                endif;

                EXPECT,
            ],
        ];
    }

    #[DataProvider('provide')]
    public function test(string $code, string $expect) : void
    {
        $this->skipIfNewerSyntax($code);
        $styler = new Styler(
            new TestFormat(rules: [RemoveTrailingBlankLines::class]),
        );
        $actual = $styler($code);
        $this->assertSame($expect, $actual);
    }

    /** @return array<string, array{0: string, 1: string}> */
    public static function provideClosingTagBeforeContinuation() : array
    {
        return [
            'else' => [
                <<<'CODE'
                <?php
                if ($a) $b = 1 ?>
                <?php else $c = 2;
                CODE,
                <<<'BRACED'
                <?php
                if ($a) { $b = 1 ?>
                <?php } else { $c = 2; }
                BRACED,
            ],
            'elseif' => [
                <<<'CODE'
                <?php
                if ($a) $b = 1 ?>
                <?php elseif ($c) $d = 2;
                CODE,
                <<<'BRACED'
                <?php
                if ($a) { $b = 1 ?>
                <?php } elseif ($c) { $d = 2; }
                BRACED,
            ],
            'chain' => [
                <<<'CODE'
                <?php
                if ($a) $b = 1 ?>
                <?php elseif ($c) $d = 2 ?>
                <?php else $e = 3;
                CODE,
                <<<'BRACED'
                <?php
                if ($a) { $b = 1 ?>
                <?php } elseif ($c) { $d = 2 ?>
                <?php } else { $e = 3; }
                BRACED,
            ],
            'adjacent' => [
                <<<'CODE'
                <?php
                if ($a) $b = 1 ?><?php else $c = 2;
                CODE,
                <<<'BRACED'
                <?php
                if ($a) { $b = 1 ?><?php } else { $c = 2; }
                BRACED,
            ],
            'comments' => [
                <<<'CODE'
                <?php
                if ($a) $b = 1 /* c */ ?>
                <?php /* d */ else $c = 2;
                CODE,
                <<<'BRACED'
                <?php
                if ($a) { $b = 1 /* c */ ?>
                <?php } /* d */ else { $c = 2; }
                BRACED,
            ],
            'if-in-if' => [
                <<<'CODE'
                <?php
                if ($a) if ($b) $c = 1 ?>
                <?php else $d = 2;
                CODE,
                <<<'BRACED'
                <?php
                if ($a) { if ($b) { $c = 1 ?>
                <?php } else { $d = 2; } }
                BRACED,
            ],
            'while-in-if' => [
                <<<'CODE'
                <?php
                if ($a) while ($b) $c = 1 ?>
                <?php else $d = 2;
                CODE,
                <<<'BRACED'
                <?php
                if ($a) { while ($b) { $c = 1 ?>
                <?php } } else { $d = 2; }
                BRACED,
            ],
            'do' => [
                <<<'CODE'
                <?php
                do $a++ ?>
                <?php while ($b);
                CODE,
                <<<'BRACED'
                <?php
                do { $a++ ?>
                <?php } while ($b);
                BRACED,
            ],
            'do-in-do' => [
                <<<'CODE'
                <?php
                do do { } while ($a) ?>
                <?php while ($b);
                CODE,
                <<<'BRACED'
                <?php
                do { do { } while ($a) ?>
                <?php } while ($b);
                BRACED,
            ],
            'if-in-do' => [
                <<<'CODE'
                <?php
                do if ($a) $b = 1 ?>
                <?php while ($c);
                CODE,
                <<<'BRACED'
                <?php
                do { if ($a) { $b = 1 ?>
                <?php } } while ($c);
                BRACED,
            ],
            'do-in-if' => [
                <<<'CODE'
                <?php
                if ($a) do $b++ ?>
                <?php while ($c); else $d = 2;
                CODE,
                <<<'BRACED'
                <?php
                if ($a) { do { $b++ ?>
                <?php } while ($c); } else { $d = 2; }
                BRACED,
            ],
        ];
    }

    /** @return array<string, array{0: string}> */
    public static function provideClosingTagEndsTheStatement() : array
    {
        return [
            'class-constant' => [
                <<<'CODE'
                <?php
                class A { const B = 1 ?>
                <?php }
                CODE,
            ],
            'class-constants' => [
                <<<'CODE'
                <?php
                class A { const B = 1, C = 2 ?>
                <?php }
                CODE,
            ],
            'trait-constant' => [
                <<<'CODE'
                <?php
                trait T { const B = 1 ?>
                <?php }
                CODE,
            ],
            'interface-constant' => [
                <<<'CODE'
                <?php
                interface I { const B = 1 ?>
                <?php }
                CODE,
            ],
            'enum-constant' => [
                <<<'CODE'
                <?php
                enum E { const B = 1 ?>
                <?php case A; }
                CODE,
            ],
            'enum-case' => [
                <<<'CODE'
                <?php
                enum E { case A ?>
                <?php case B; }
                CODE,
            ],
            'backed-enum-case' => [
                <<<'CODE'
                <?php
                enum E: int { case A = 1 ?>
                <?php case B = 2; }
                CODE,
            ],
            'abstract-method' => [
                <<<'CODE'
                <?php
                abstract class A { abstract public function f() ?>
                <?php }
                CODE,
            ],
            'interface-method' => [
                <<<'CODE'
                <?php
                interface I { function f() ?>
                <?php }
                CODE,
            ],
            'interface-method-return-type' => [
                <<<'CODE'
                <?php
                interface I { public function f(): string ?>
                <?php }
                CODE,
            ],
            'interface-magic-method' => [
                <<<'CODE'
                <?php
                interface I { public function __toString(): string ?>
                <?php }
                CODE,
            ],
            'trait-abstract-method' => [
                <<<'CODE'
                <?php
                trait T { abstract function f() ?>
                <?php }
                CODE,
            ],
            'trait-use' => [
                <<<'CODE'
                <?php
                class A { use T ?>
                <?php }
                CODE,
            ],
            'enum-trait-use' => [
                <<<'CODE'
                <?php
                enum E { use T ?>
                <?php case A; }
                CODE,
            ],
            'use-before-block' => [
                <<<'CODE'
                <?php
                use Foo\Bar ?>
                <?php { $b = (1); }
                CODE,
            ],
            'use-function-before-block' => [
                <<<'CODE'
                <?php
                use function Foo\bar ?>
                <?php { $b = (1); }
                CODE,
            ],
            'use-const-before-block' => [
                <<<'CODE'
                <?php
                use const Foo\BAR ?>
                <?php { $b = (1); }
                CODE,
            ],
            'namespace-before-block' => [
                <<<'CODE'
                <?php
                namespace Foo ?>
                <?php { $b = (1); }
                CODE,
            ],
            'arrow-function-ternary' => [
                <<<'CODE'
                <?php
                $f = fn () => $a ? 1 : 2 ?>
                <p></p>
                CODE,
            ],
            'echo-tag-elvis-chain' => [
                <<<'CODE'
                <p><?= $a ?: $b ?: $c ?></p>
                CODE,
            ],
            'property' => [
                <<<'CODE'
                <?php
                class A { public $a = 1 ?>
                <?php }
                CODE,
            ],
            'for-header' => [
                <<<'CODE'
                <?php
                for ($i = 0 ?>
                <?php $i < 3; $i++) { }
                CODE,
            ],
            'interface-hook' => [
                <<<'CODE'
                <?php
                interface I { public int $a { get ?>
                <?php } }
                CODE,
            ],
            'abstract-hook' => [
                <<<'CODE'
                <?php
                abstract class A { abstract public int $a { get ?>
                <?php } }
                CODE,
            ],
            'abstract-set-hook' => [
                <<<'CODE'
                <?php
                abstract class A { abstract public int $a { set ?>
                <?php } }
                CODE,
            ],
        ];
    }

    #[DataProvider('provideClosingTagEndsTheStatement')]
    public function testClosingTagEndsTheStatement(string $code) : void
    {
        $parser = new Parser(new TestFormat());
        $parser($code);
        $this->assertSame([], $parser->listNesting());
    }

    /** @return array<string, array{0: string}> */
    public static function provideSemicolonEndsCaseLabelAfterExpression() : array
    {
        return [
            'ternary' => [
                <<<'CODE'
                <?php
                switch ($a) {
                    case $b ? 1 : 2;
                        echo 3;
                }

                $c = ($d);

                CODE,
            ],
            'elvis' => [
                <<<'CODE'
                <?php
                switch ($a) {
                    case $b ?: 2;
                        echo 3;
                }

                $c = ($d);

                CODE,
            ],
            'nested-ternary' => [
                <<<'CODE'
                <?php
                switch ($a) {
                    case $b ? ($c ? 1 : 2) : 3;
                        echo 3;
                }

                $c = ($d);

                CODE,
            ],
            'arrow-function' => [
                <<<'CODE'
                <?php
                switch ($a) {
                    case fn () => 1;
                        echo 3;
                }

                $c = ($d);

                CODE,
            ],
            'ternary-before-case' => [
                <<<'CODE'
                <?php
                switch ($a) {
                    case $b ? 1 : 2;
                    case 3:
                        echo 3;
                }

                $c = ($d);

                CODE,
            ],
            'ternary-alternative' => [
                <<<'CODE'
                <?php
                switch ($a):
                    case $b ? 1 : 2;
                        echo 3;
                endswitch;
                $c = ($d);

                CODE,
            ],
        ];
    }

    #[DataProvider('provideSemicolonEndsCaseLabelAfterExpression')]
    public function testSemicolonEndsCaseLabelAfterExpression(string $code) : void
    {
        $styler = new Styler(
            new TestFormat(rules: [RemoveTrailingBlankLines::class]),
        );
        $this->assertSame($code, $styler($code));
    }

    /** @return array<string, array{0: string, 1: string}> */
    public static function provideBracelessBody() : array
    {
        return [
            'closure' => [
                <<<'CODE'
                <?php
                if ($q) $f = function () { return 1; };
                $z = ($y);
                CODE,
                <<<'CODE'
                <?php
                if ($q) { $f = function () { return 1; }; }
                $z = ($y);
                CODE,
            ],
            'closure-argument' => [
                <<<'CODE'
                <?php
                if ($q) foo(function () { return 1; });
                $z = ($y);
                CODE,
                <<<'CODE'
                <?php
                if ($q) { foo(function () { return 1; }); }
                $z = ($y);
                CODE,
            ],
            'anonymous-class' => [
                <<<'CODE'
                <?php
                while ($q) $o = new class { };
                $z = ($y);
                CODE,
                <<<'CODE'
                <?php
                while ($q) { $o = new class { }; }
                $z = ($y);
                CODE,
            ],
            'match' => [
                <<<'CODE'
                <?php
                foreach ($a as $b) $m = match ($x) { 1 => 2, default => 3 };
                $z = ($y);
                CODE,
                <<<'CODE'
                <?php
                foreach ($a as $b) { $m = match ($x) { 1 => 2, default => 3 }; }
                $z = ($y);
                CODE,
            ],
            'nested-elseif-chain' => [
                <<<'CODE'
                <?php
                if ($q) if ($r) $a = 1; elseif ($s) $b = 2; else $c = 3;
                $z = ($y);
                CODE,
                <<<'CODE'
                <?php
                if ($q) { if ($r) { $a = 1; } elseif ($s) { $b = 2; } else { $c = 3; } }
                $z = ($y);
                CODE,
            ],
            'try-catch' => [
                <<<'CODE'
                <?php
                if ($q) try { $y = 1; } catch (E $e) { }
                $z = ($y);
                CODE,
                <<<'CODE'
                <?php
                if ($q) { try { $y = 1; } catch (E $e) { } }
                $z = ($y);
                CODE,
            ],
            'switch-in-else' => [
                <<<'CODE'
                <?php
                if ($q) $a = 1; else switch ($x) { case 1: $y = 1; }
                $z = ($y);
                CODE,
                <<<'CODE'
                <?php
                if ($q) { $a = 1; } else { switch ($x) { case 1: $y = 1; } }
                $z = ($y);
                CODE,
            ],
            'do-in-if' => [
                <<<'CODE'
                <?php
                if ($q) do $a++; while ($b);
                $z = ($y);
                CODE,
                <<<'CODE'
                <?php
                if ($q) { do { $a++; } while ($b); }
                $z = ($y);
                CODE,
            ],
        ];
    }

    #[DataProvider('provideBracelessBody')]
    public function testBracelessBodyPrintsAsBraced(
        string $code,
        string $braced,
    ) : void
    {
        $styler = new Styler(
            new TestFormat(rules: [RemoveTrailingBlankLines::class]),
        );
        $this->assertSame($styler($braced), $styler($code));
    }

    /** @return array<string, array{0: string}> */
    public static function provideClosingTagEndsStatement() : array
    {
        $cases = [
            'label case-before-statement' => [
                <<<'CODE'
                <?php
                switch ($a) { case 1{end}
                <?php echo (2); }
                $c = ($d);
                CODE,
            ],
            'label case-before-statements' => [
                <<<'CODE'
                <?php
                switch ($a) { case 1{end}
                <?php echo (2);
                echo (3);
                break; }
                $c = ($d);
                CODE,
            ],
            'label default-before-statements' => [
                <<<'CODE'
                <?php
                switch ($a): default{end}
                <?php echo (2);
                echo (3);
                endswitch;
                $c = ($d);
                CODE,
            ],
            'label case-before-closing-brace' => [
                <<<'CODE'
                <?php
                switch ($a) { case 1{end}
                <?php }
                $c = ($d);
                CODE,
            ],
            'label default-before-closing-brace' => [
                <<<'CODE'
                <?php
                switch ($a) { default{end}
                <?php }
                $c = ($d);
                CODE,
            ],
            'label case-before-case' => [
                <<<'CODE'
                <?php
                switch ($a) { case 1{end}
                <?php case 2: echo (2); }
                $c = ($d);
                CODE,
            ],
            'label case-before-default' => [
                <<<'CODE'
                <?php
                switch ($a) { case 1{end}
                <?php default: echo (2); }
                $c = ($d);
                CODE,
            ],
            'label default-after-case' => [
                <<<'CODE'
                <?php
                switch ($a) { case 1: echo 1; default{end}
                <?php echo (2); }
                $c = ($d);
                CODE,
            ],
            'label ternary-case' => [
                <<<'CODE'
                <?php
                switch ($a) { case $b ? 1 : 2{end}
                <?php echo (2); }
                $c = ($d);
                CODE,
            ],
            'label case-before-html' => [
                <<<'CODE'
                <?php
                switch ($a) { case 1{end}
                x
                <?php break; }
                $c = ($d);
                CODE,
            ],
            'label alternative-default' => [
                <<<'CODE'
                <?php
                switch ($a): default{end}
                <?php endswitch;
                $c = ($d);
                CODE,
            ],
            'label alternative-case' => [
                <<<'CODE'
                <?php
                switch ($a): case 1{end}
                <?php echo 1; endswitch;
                $c = ($d);
                CODE,
            ],
        ];

        $statements = [
            'echo 1',
            'echo $a ? 1 : 2',
            'echo $a ?: 2',
            '$a = $b ? ($c ? 1 : 2) : 3',
            '$f = fn () => $a ? 1 : 2',
            'global $a, $b',
            'static $a = $b ? 1 : 2',
            'unset($a)',
            'return $a ? 1 : 2',
            'throw new E()',
            'yield $a ? 1 : 2',
            'yield from $a',
            'echo yield 1',
            'do $a ++; while ($b)',
            'while ($a)',
            'for (;;)',
            'foreach ($a as $b)',
            'if ($a)',
            'if ($a) $b = 1; elseif ($c)',
            'if ($a) $b = 1; else',
            'goto a',
        ];

        foreach ($statements as $statement) {
            $cases["function {$statement}"] = [
                "<?php\nfunction f()\n{\n    {$statement}{end}\n<?php \$c = (\$d);\n}\n",
            ];
        }

        $declarations = [
            'namespace Foo',
            'use Foo\\Bar',
            'use Foo\\{Bar, Baz}',
            'use function Foo\\bar',
            'use const Foo\\BAR',
            'const A = 1, B = 2',
            'const A = true ? 1 : 2',
            'declare(ticks=1)',
        ];

        foreach ($declarations as $declaration) {
            $cases["file {$declaration}"] = [
                "<?php\n{$declaration}{end}\n<?php \$c = (\$d);\n",
            ];
        }

        return $cases;
    }

    #[DataProvider('provideClosingTagEndsStatement')]
    public function testClosingTagEndsStatement(string $template) : void
    {
        $styler = new Styler(
            new TestFormat(rules: [RemoveTrailingBlankLines::class]),
        );
        $semicolon = $styler(str_replace('{end}', '; ?>', $template));
        $this->assertSame(1, substr_count($semicolon, '; ?>'));
        $expect = str_replace('; ?>', ' ?>', $semicolon);
        $this->assertSame($expect, $styler(str_replace('{end}', ' ?>', $template)));
    }

    /** @return array<string, array{0: string}> */
    public static function provideClosingTagEndsMember() : array
    {
        $cases = [];

        $members = [
            'abstract class A' => [
                'const B = 1, C = 2',
                'public const int B = $a ? 1 : 2',
                'public $a = 1',
                'public static ?int $a, $b',
                'use T, U',
                'abstract public function f()',
                'abstract public function f(): ?static',
                'abstract public function __toString(): string',
                'abstract public function f(int $a = 1, string ...$b): void',
                'public int $a { get => $this->a ?? 0',
                'public int $a { set => $value',
            ],
            'interface I' => [
                'function f()',
                'public static function __callStatic($a, $b): mixed',
                'public int $a { get',
                'public int $a { get; set',
            ],
            'enum E: int' => [
                'case A = 1 + 1',
                'const B = self::A',
                'use T',
            ],
        ];

        foreach ($members as $declaration => $list) {
            foreach ($list as $member) {
                $close = str_contains($member, '{') ? ' }' : '';
                $cases["{$declaration} {$member}"] = [
                    "<?php\n{$declaration}\n{\n    {$member}{end}{$close}\n}\n\n\$c = (\$d);\n",
                ];
            }
        }

        return $cases;
    }

    #[DataProvider('provideClosingTagEndsMember')]
    public function testClosingTagEndsMember(string $template) : void
    {
        $this->skipIfNewerSyntax(str_replace('{end}', ';', $template));
        $styler = new Styler(
            new TestFormat(rules: [RemoveTrailingBlankLines::class]),
        );
        $tagged = $styler(str_replace('{end}', " ?>\n<?php", $template));
        $this->assertSame(1, substr_count($tagged, " ?>\n<?php"));
        $this->assertSame(
            $styler(str_replace('{end}', ';', $template)),
            $styler(str_replace(" ?>\n<?php", ';', $tagged)),
        );
    }

    #[DataProvider('provideClosingTagBeforeContinuation')]
    public function testClosingTagBeforeContinuation(
        string $code,
        string $braced,
    ) : void
    {
        $styler = new Styler(
            new TestFormat(rules: [RemoveTrailingBlankLines::class]),
        );
        $this->assertSame($styler($braced), $styler($code));
    }
}
