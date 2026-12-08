<?php
declare(strict_types=1);

namespace PhpStyler\Rule\TokenRule;

use PhpStyler\Rule\LineRule\RemoveTrailingBlankLines;
use PhpStyler\Styler;
use PhpStyler\TestFormat;
use PhpStyler\Token\AToken;
use PhpStyler\Token\TLineBreak;
use PhpStyler\Token\TNew;
use PhpStyler\Token\TSpace;
use PhpStyler\Token\TUnqualifiedName;
use PhpStyler\Token\TUse;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class NormalizeImportsTest extends TestCase
{
    /** @return array<string, array{0: string, 1: string}> */
    public static function provide() : array
    {
        return [
            // --- ordering tests (from OrderImportsTest) ---
            'mixed-imports' => [
                <<<'CODE'
                <?php
                use function Foo\bar;
                use Baz\Qux;
                use const Foo\BAR;
                use Alpha\Beta;
                use function Alpha\gamma;
                use const Zed\THING;

                new Qux();
                new Beta();
                bar();
                gamma();
                echo BAR;
                echo THING;
                CODE,
                <<<'EXPECT'
                <?php
                use Alpha\Beta;
                use Baz\Qux;

                use const Foo\BAR;
                use const Zed\THING;

                use function Alpha\gamma;
                use function Foo\bar;

                new Qux();
                new Beta();
                bar();
                gamma();
                echo BAR;
                echo THING;

                EXPECT,
            ],
            'already-grouped' => [
                <<<'CODE'
                <?php
                use Alpha\Beta;
                use Baz\Qux;
                use const Foo\BAR;
                use function Foo\bar;

                new Beta();
                new Qux();
                echo BAR;
                bar();
                CODE,
                <<<'EXPECT'
                <?php
                use Alpha\Beta;
                use Baz\Qux;

                use const Foo\BAR;

                use function Foo\bar;

                new Beta();
                new Qux();
                echo BAR;
                bar();

                EXPECT,
            ],
            'only-classlikes' => [
                <<<'CODE'
                <?php
                use Zed\Omega;
                use Alpha\Beta;
                use Foo\Bar;

                new Omega();
                new Beta();
                new Bar();
                CODE,
                <<<'EXPECT'
                <?php
                use Alpha\Beta;
                use Foo\Bar;
                use Zed\Omega;

                new Omega();
                new Beta();
                new Bar();

                EXPECT,
            ],
            'class-and-function' => [
                <<<'CODE'
                <?php
                use function Foo\bar;
                use Alpha\Beta;
                use function Alpha\gamma;
                use Baz\Qux;

                new Beta();
                new Qux();
                bar();
                gamma();
                CODE,
                <<<'EXPECT'
                <?php
                use Alpha\Beta;
                use Baz\Qux;

                use function Alpha\gamma;
                use function Foo\bar;

                new Beta();
                new Qux();
                bar();
                gamma();

                EXPECT,
            ],
            'imports-before-class' => [
                <<<'CODE'
                <?php
                use Baz\Qux;
                use Alpha\Beta;
                class Foo extends Beta implements Qux {}
                CODE,
                <<<'EXPECT'
                <?php
                use Alpha\Beta;
                use Baz\Qux;

                class Foo extends Beta implements Qux
                {
                }

                EXPECT,
            ],
            'alphabetize-within-kind' => [
                <<<'CODE'
                <?php
                use Zed\Omega;
                use alpha\beta;
                use Foo\Bar;

                new Omega();
                new beta();
                new Bar();
                CODE,
                <<<'EXPECT'
                <?php
                use alpha\beta;
                use Foo\Bar;
                use Zed\Omega;

                new Omega();
                new beta();
                new Bar();

                EXPECT,
            ],

            // --- remove-unused tests (from RemoveUnusedImportsTest) ---
            'classlike-used-in-code' => [
                <<<'CODE'
                <?php
                use Foo\Bar;

                class Baz extends Bar
                {
                }
                CODE,
                <<<'EXPECT'
                <?php
                use Foo\Bar;

                class Baz extends Bar
                {
                }

                EXPECT,
            ],
            'classlike-unused' => [
                <<<'CODE'
                <?php
                use Foo\Bar;

                class Baz
                {
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Baz
                {
                }

                EXPECT,
            ],
            'function-import-used' => [
                <<<'CODE'
                <?php
                use function Foo\bar;

                bar();
                CODE,
                <<<'EXPECT'
                <?php
                use function Foo\bar;

                bar();

                EXPECT,
            ],
            'function-import-unused' => [
                <<<'CODE'
                <?php
                use function Foo\bar;

                baz();
                CODE,
                <<<'EXPECT'
                <?php
                baz();

                EXPECT,
            ],
            'const-import-used' => [
                <<<'CODE'
                <?php
                use const Foo\BAR;

                echo BAR;
                CODE,
                <<<'EXPECT'
                <?php
                use const Foo\BAR;

                echo BAR;

                EXPECT,
            ],
            'const-import-unused' => [
                <<<'CODE'
                <?php
                use const Foo\BAR;

                echo "hello";
                CODE,
                <<<'EXPECT'
                <?php
                echo "hello";

                EXPECT,
            ],
            'imports-used-in-another-case' => [
                <<<'CODE'
                <?php
                use Foo\Bar;
                use function Foo\bazDib;

                new bar();
                BAZDIB();
                CODE,
                <<<'EXPECT'
                <?php
                use Foo\Bar;

                use function Foo\bazDib;

                new bar();
                BAZDIB();

                EXPECT,
            ],
            'const-import-used-as-case' => [
                <<<'CODE'
                <?php
                use const Foo\BAR;

                switch ($a) {
                    case BAR:
                        break;
                }
                CODE,
                <<<'EXPECT'
                <?php
                use const Foo\BAR;

                switch ($a) {
                    case BAR:
                        break;
                }

                EXPECT,
            ],
            'function-import-named-like-type-used' => [
                <<<'CODE'
                <?php
                use function Foo\object;
                use function Foo\string;

                $a = string('b');
                $c = foo(object());
                CODE,
                <<<'EXPECT'
                <?php
                use function Foo\object;
                use function Foo\string;

                $a = string('b');
                $c = foo(object());

                EXPECT,
            ],
            'statement-with-several-imports-some-used' => [
                <<<'CODE'
                <?php
                use Foo\Bar as Bar, Foo\Baz as Baz;

                new Bar();
                CODE,
                <<<'EXPECT'
                <?php
                use Foo\Bar as Bar, Foo\Baz as Baz;

                new Bar();

                EXPECT,
            ],
            'trailing-comments-stay-with-imports' => [
                <<<'CODE'
                <?php
                use Foo\Zed; // zed note
                use Foo\Bar; // bar note

                new Bar();
                new Zed();
                CODE,
                <<<'EXPECT'
                <?php
                use Foo\Bar; // bar note
                use Foo\Zed; // zed note

                new Bar();
                new Zed();

                EXPECT,
            ],
            'trailing-comment-of-dropped-import-stays' => [
                <<<'CODE'
                <?php
                use Foo\Zed; // zed note
                use Foo\Bar; // keep me
                use Foo\Baz;

                new Baz();
                new Zed();
                CODE,
                <<<'EXPECT'
                <?php
                // keep me
                use Foo\Baz;
                use Foo\Zed; // zed note

                new Baz();
                new Zed();

                EXPECT,
            ],
            'trailing-comment-of-only-dropped-import-stays' => [
                <<<'CODE'
                <?php
                use Foo\Bar; // keep me

                new Baz();
                CODE,
                <<<'EXPECT'
                <?php
                // keep me

                new Baz();

                EXPECT,
            ],
            'function-import-unqualified-used' => [
                <<<'CODE'
                <?php
                use function bar;

                bar();
                CODE,
                <<<'EXPECT'
                <?php
                use function bar;

                bar();

                EXPECT,
            ],
            'const-import-unqualified-used' => [
                <<<'CODE'
                <?php
                use const BAR;

                echo BAR;
                CODE,
                <<<'EXPECT'
                <?php
                use const BAR;

                echo BAR;

                EXPECT,
            ],
            'function-import-aliased-used' => [
                <<<'CODE'
                <?php
                use function Foo\bar as baz;

                baz();
                CODE,
                <<<'EXPECT'
                <?php
                use function Foo\bar as baz;

                baz();

                EXPECT,
            ],
            'const-import-aliased-used' => [
                <<<'CODE'
                <?php
                use const Foo\BAR as BAZ;

                echo BAZ;
                CODE,
                <<<'EXPECT'
                <?php
                use const Foo\BAR as BAZ;

                echo BAZ;

                EXPECT,
            ],
            'aliased-import-used-by-alias' => [
                <<<'CODE'
                <?php
                use Foo\Bar as Baz;

                class Qux extends Baz
                {
                }
                CODE,
                <<<'EXPECT'
                <?php
                use Foo\Bar as Baz;

                class Qux extends Baz
                {
                }

                EXPECT,
            ],
            'import-used-in-docblock-param' => [
                <<<'CODE'
                <?php
                use Foo\Bar;

                class Baz
                {
                    /** @param Bar $bar */
                    public function qux($bar)
                    {
                    }
                }
                CODE,
                <<<'EXPECT'
                <?php
                use Foo\Bar;

                class Baz
                {
                    /** @param Bar $bar */
                    public function qux($bar)
                    {
                    }
                }

                EXPECT,
            ],
            'import-used-in-generic-type' => [
                <<<'CODE'
                <?php
                use Foo\Bar;

                class Baz
                {
                    /** @return array<string, Bar> */
                    public function qux()
                    {
                    }
                }
                CODE,
                <<<'EXPECT'
                <?php
                use Foo\Bar;

                class Baz
                {
                    /** @return array<string, Bar> */
                    public function qux()
                    {
                    }
                }

                EXPECT,
            ],
            'multiple-imports-some-unused' => [
                <<<'CODE'
                <?php
                use Foo\Alpha;
                use Foo\Beta;
                use Foo\Gamma;

                class Baz extends Alpha
                {
                    public function qux() : Gamma
                    {
                    }
                }
                CODE,
                <<<'EXPECT'
                <?php
                use Foo\Alpha;
                use Foo\Gamma;

                class Baz extends Alpha
                {
                    public function qux() : Gamma
                    {
                    }
                }

                EXPECT,
            ],
            'all-imports-used' => [
                <<<'CODE'
                <?php
                use Foo\Alpha;
                use Foo\Beta;

                class Baz extends Alpha implements Beta
                {
                }
                CODE,
                <<<'EXPECT'
                <?php
                use Foo\Alpha;
                use Foo\Beta;

                class Baz extends Alpha implements Beta
                {
                }

                EXPECT,
            ],
            'all-imports-unused' => [
                <<<'CODE'
                <?php
                use Foo\Alpha;
                use Foo\Beta;

                class Baz
                {
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Baz
                {
                }

                EXPECT,
            ],
            'all-imports-unused-before-docblock' => [
                <<<'CODE'
                <?php
                // license
                use Foo\Alpha;

                /**
                 * Baz
                 */
                class Baz
                {
                }
                CODE,
                <<<'EXPECT'
                <?php
                // license

                /**
                 * Baz
                 */
                class Baz
                {
                }

                EXPECT,
            ],
            'all-imports-unused-in-template' => [
                "<p>x</p>\n<?php use Foo\\Alpha; ?>\n<p>y</p>\n",
                "<p>x</p>\n<?php ?>\n<p>y</p>\n",
            ],
            'all-imports-unused-in-braced-namespace-before-docblock' => [
                <<<'CODE'
                <?php
                namespace Qux {
                    use Foo\Alpha;

                    /**
                     * Baz
                     */
                    class Baz
                    {
                    }
                }
                CODE,
                <<<'EXPECT'
                <?php
                namespace Qux
                {
                    /**
                     * Baz
                     */
                    class Baz
                    {
                    }
                }

                EXPECT,
            ],
            'all-imports-unused-after-namespace-before-docblock' => [
                <<<'CODE'
                <?php
                namespace Qux;

                use Foo\Alpha;

                /**
                 * Baz
                 */
                class Baz
                {
                }
                CODE,
                <<<'EXPECT'
                <?php
                namespace Qux;

                /**
                 * Baz
                 */
                class Baz
                {
                }

                EXPECT,
            ],

            // --- closure use is not an import ---
            'closure-use-not-treated-as-import' => [
                <<<'CODE'
                <?php
                class Baz
                {
                    public function qux() : \Closure
                    {
                        $x = 1;
                        $fn = function () use ($x) : int {
                            return $x;
                        };
                        return $fn;
                    }
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Baz
                {
                    public function qux() : \Closure
                    {
                        $x = 1;
                        $fn = function () use ($x) : int {
                            return $x;
                        };
                        return $fn;
                    }
                }

                EXPECT,
            ],

            // --- combined test ---
            'import-ended-by-closing-tag' => [
                <<<'CODE'
                <?php
                use Foo\Zed;
                use Foo\Bar ?>
                <?php
                echo new Bar(new Zed());
                CODE,
                <<<'EXPECT'
                <?php
                use Foo\Bar;
                use Foo\Zed;

                ?>
                <?php
                echo new Bar(new Zed());

                EXPECT,
            ],
            'import-ended-by-closing-tag-after-blank-line' => [
                <<<'CODE'
                <?php
                use Foo\Zed;
                use Foo\Bar

                ?>
                <?php
                echo new Bar(new Zed());
                CODE,
                <<<'EXPECT'
                <?php
                use Foo\Bar;
                use Foo\Zed;

                ?>
                <?php
                echo new Bar(new Zed());

                EXPECT,
            ],
            'import-ended-by-semicolon-before-closing-tag' => [
                <<<'CODE'
                <?php
                use Foo\Zed;
                use Foo\Bar; ?>
                <?php
                echo new Bar(new Zed());
                CODE,
                <<<'EXPECT'
                <?php
                use Foo\Bar;
                use Foo\Zed;

                ?>
                <?php
                echo new Bar(new Zed());

                EXPECT,
            ],
            'unused-import-ended-by-closing-tag' => [
                <<<'CODE'
                <?php
                use Foo\Bar ?>
                <p>html</p>
                CODE,
                <<<'EXPECT'
                <?php ?>
                <p>html</p>
                EXPECT,
            ],
            'unused-import-before-closing-tag' => [
                <<<'CODE'
                <?php
                use Foo\Bar;
                ?>
                <p>html</p>
                CODE,
                <<<'EXPECT'
                <?php ?>
                <p>html</p>
                EXPECT,
            ],
            'unused-import-after-blank-line-before-closing-tag' => [
                <<<'CODE'
                <?php

                use Foo\Bar;
                ?>
                <p>html</p>
                CODE,
                <<<'EXPECT'
                <?php

                ?>
                <p>html</p>
                EXPECT,
            ],
            'unused-import-after-code-before-closing-tag' => [
                <<<'CODE'
                <?php
                echo 1;
                use Foo\Bar;
                ?>
                <p>html</p>
                CODE,
                <<<'EXPECT'
                <?php
                echo 1;
                ?>
                <p>html</p>
                EXPECT,
            ],
            'remove-unused-then-order' => [
                <<<'CODE'
                <?php
                use function Zed\omega;
                use Foo\Unused;
                use const Alpha\BETA;
                use Baz\Qux;
                use function Alpha\gamma;
                use Alpha\Beta;
                use const Foo\UNUSED_CONST;

                new Qux();
                new Beta();
                gamma();
                omega();
                echo BETA;
                CODE,
                <<<'EXPECT'
                <?php
                use Alpha\Beta;
                use Baz\Qux;

                use const Alpha\BETA;

                use function Alpha\gamma;
                use function Zed\omega;

                new Qux();
                new Beta();
                gamma();
                omega();
                echo BETA;

                EXPECT,
            ],
            'qualified-function-call-and-name-in-body' => [
                <<<'CODE'
                <?php
                use Foo\Bar;

                Foo\make();
                $x = Foo\Thing::class;
                Bar::things();
                CODE,
                <<<'EXPECT'
                <?php
                use Foo\Bar;

                Foo\make();
                $x = Foo\Thing::class;
                Bar::things();

                EXPECT,
            ],
            'group-kept-for-any-used-name' => [
                <<<'CODE'
                <?php
                use Foo\{Bar, Baz};
                use Qux\{Quux, Corge};

                new Bar();
                CODE,
                <<<'EXPECT'
                <?php
                use Foo\{Bar, Baz};

                new Bar();

                EXPECT,
            ],
            'group-sorted-with-imports' => [
                <<<'CODE'
                <?php
                use Zed\Thing;
                use Foo\{Bar, Baz};

                new Baz();
                new Thing();
                CODE,
                <<<'EXPECT'
                <?php
                use Foo\{Bar, Baz};
                use Zed\Thing;

                new Baz();
                new Thing();

                EXPECT,
            ],
        ];
    }

    #[DataProvider('provide')]
    public function test(string $code, string $expect) : void
    {
        $styler = new Styler(
            new TestFormat(rules: [
                NormalizeImports::class,
                RemoveTrailingBlankLines::class,
            ]),
        );

        $actual = $styler($code);
        $this->assertSame($expect, $actual);
    }

    public function testGroupWithAddedTrailingCommaIsSorted() : void
    {
        $styler = new Styler(
            new TestFormat(rules: [
                NormalizeTrailingCommas::class,
                NormalizeImports::class,
                RemoveTrailingBlankLines::class,
            ]),
        );

        $actual = $styler(
            "<?php\nuse Zed\\Thing;\nuse Foo\\{Bar, Baz};\n\nnew Baz();\nnew Thing();\n",
        );

        $this->assertSame(
            "<?php\nuse Foo\\{Bar, Baz};\nuse Zed\\Thing;\n\nnew Baz();\nnew Thing();\n",
            $actual,
        );
    }

    /**
     * Defense-in-depth: if a use statement is missing its TUseEndSemicolon
     * (e.g., an earlier rule mangled the stream), the collector must not
     * silently consume the rest of the file. The malformed use should be
     * passed through as-is, preserving downstream tokens.
     */
    public function testMalformedUseDoesNotConsumeFollowingTokens() : void
    {
        $tokens = [
            new TUse(AToken::SYNTHETIC, 'use'),
            new TSpace(AToken::SYNTHETIC, ' '),
            new TUnqualifiedName(AToken::SYNTHETIC, 'Foo'),

            // NO TUseEndSemicolon here — simulates a malformed stream
            new TLineBreak(AToken::SYNTHETIC, "\n"),
            new TNew(AToken::SYNTHETIC, 'new'),
            new TSpace(AToken::SYNTHETIC, ' '),
            new TUnqualifiedName(AToken::SYNTHETIC, 'Bar'),
        ];

        $rule = new NormalizeImports();
        $result = $rule->apply($tokens);

        $hasNew = false;

        foreach ($result as $token) {
            if ($token instanceof TNew) {
                $hasNew = true;
                break;
            }
        }

        $this->assertTrue(
            $hasNew,
            'TNew token must survive a malformed use statement',
        );
    }
}
