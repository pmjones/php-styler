<?php
declare(strict_types=1);

namespace PhpStyler\Rule\TokenRule;

use PhpStyler\Format\DeclarationFormat;
use PhpStyler\SkipsNewerSyntax;
use PhpStyler\Styler;
use PhpStyler\Token\AToken;
use PhpStyler\Token\TInt;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ConvertLongTypeNamesTest extends TestCase
{
    use SkipsNewerSyntax;

    /** @return array<string, array{0: string, 1: string}> */
    public static function provide() : array
    {
        return [
            'params-and-return' => [
                <<<'CODE'
                <?php
                function foo(Integer $a, double $b, REAL $c, boolean $d) : integer
                {
                    return $a;
                }
                CODE,
                <<<'EXPECT'
                <?php
                function foo(int $a, float $b, float $c, bool $d) : int
                {
                    return $a;
                }

                EXPECT,
            ],
            'nullable-reference-variadic-closure' => [
                <<<'CODE'
                <?php
                function bar(?integer $a, boolean &$b, double ...$c) : ?real
                {
                    $d = fn (integer $e) : double => $e;
                    $f = function (boolean $g) use ($a) : real {
                        return $g;
                    };
                }
                CODE,
                <<<'EXPECT'
                <?php
                function bar(?int $a, bool &$b, float ...$c) : ?float
                {
                    $d = fn (int $e) : float => $e;
                    $f = function (bool $g) use ($a) : float {
                        return $g;
                    };
                }

                EXPECT,
            ],
            'union' => [
                <<<'CODE'
                <?php
                function baz(string|integer $a, (A&B)|integer $b, null|boolean $c) {}
                CODE,
                <<<'EXPECT'
                <?php
                function baz(int|string $a, (A&B)|int $b, ?bool $c)
                {
                }

                EXPECT,
            ],
            'properties-and-promoted-params' => [
                <<<'CODE'
                <?php
                class Foo
                {
                    public integer $a;
                    public static double $b;
                    var boolean $c;
                    public readonly real $d;

                    public function __construct(private integer $e, #[Bar] boolean $f) {}

                    public function qux(/* c */ integer $g) {}
                }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public static float $b;

                    public int $a;

                    public bool $c;

                    public readonly float $d;

                    public function __construct(private int $e, #[Bar] bool $f)
                    {
                    }

                    public function qux(
                        /* c */ int $g,
                    ) {
                    }
                }

                EXPECT,
            ],
            'imported-class' => [
                <<<'CODE'
                <?php
                namespace Foo;

                use Bar\Integer;

                function baz(Integer $a) {}
                CODE,
                <<<'EXPECT'
                <?php
                namespace Foo;

                function baz(int $a)
                {
                }

                EXPECT,
            ],
            'class-only-positions' => [
                <<<'CODE'
                <?php
                function baz(A&integer $a, (integer&A)|null $b) {}

                try {
                } catch (integer $c) {
                } catch (A|double $d) {
                }
                CODE,
                <<<'EXPECT'
                <?php
                function baz(A&integer $a, (integer&A)|null $b)
                {
                }

                try {
                } catch (integer $c) {
                } catch (A|double $d) {
                }

                EXPECT,
            ],
            'after-catch' => [
                <<<'CODE'
                <?php
                try {
                } catch (integer $a) {
                }

                function baz(integer $b, (double /* c */ &A)|null $c) {}
                CODE,
                <<<'EXPECT'
                <?php
                try {
                } catch (integer $a) {
                }

                function baz(
                    int $b,
                    (double /* c */&A)|null $c,
                ) {
                }

                EXPECT,
            ],
            'not-types' => [
                <<<'CODE'
                <?php
                function baz(\integer $a, Foo\real $b) : \double {}

                $c = new Integer();
                $d = Integer::ZERO;
                $e = $f instanceof Boolean;
                integer();

                class Integer
                {
                    const integer = 1;
                }
                CODE,
                <<<'EXPECT'
                <?php
                function baz(\integer $a, Foo\real $b) : \double
                {
                }

                $c = new Integer();
                $d = Integer::ZERO;
                $e = $f instanceof Boolean;
                integer();

                class Integer
                {
                    public const integer = 1;
                }

                EXPECT,
            ],
        ];
    }

    #[DataProvider('provide')]
    public function test(string $code, string $expect) : void
    {
        $this->skipIfNewerSyntax($code);
        $format = new DeclarationFormat();
        $format->rules = [ConvertLongTypeNames::class => []] + $format->rules;
        $styler = new Styler($format);
        $actual = $styler($code);
        $this->assertSame($expect, $actual);
        $this->assertSame($expect, $styler($actual));
    }

    public function testTokenKeysWithGaps() : void
    {
        $code = '<?php function baz((integer&A)|null $a, integer $b) {}';
        $tokens = (new Styler(new DeclarationFormat()))->parse($code);
        $keys = range(0, 2 * (count($tokens) - 1), 2);
        $rule = new ConvertLongTypeNames();
        $actual = $rule->apply(array_combine($keys, $tokens));
        $ints = array_filter($actual, fn (AToken $token) => $token instanceof TInt);
        $this->assertCount(1, $ints);
    }
}
