<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Format\DeclarationFormat;
use PhpStyler\Format\PlainFormat;
use PhpStyler\Parser;
use PhpStyler\Styler;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class AnOperandEndTest extends TestCase
{
    private const OPERANDS = [
        'variable' => '$a',
        'name' => 'FOO',
        'qualified-name' => 'Foo\BAR',
        'fully-qualified-name' => '\FOO',
        'relative-name' => 'namespace\FOO',
        'integer' => '1',
        'float' => '1.5',
        'single-quoted' => "'a'",
        'interpolated' => '"{$a}b"',
        'heredoc' => "<<<A\nb\nA",
        'nowdoc' => "<<<'A'\nb\nA",
        'backtick' => '`ls`',
        'magic-class' => '__CLASS__',
        'magic-dir' => '__DIR__',
        'magic-file' => '__FILE__',
        'magic-function' => '__FUNCTION__',
        'magic-line' => '__LINE__',
        'magic-method' => '__METHOD__',
        'magic-namespace' => '__NAMESPACE__',
        'magic-property' => '__PROPERTY__',
        'magic-trait' => '__TRAIT__',
        'post-increment' => '$a++',
        'post-decrement' => '$a--',
        'call' => 'f()',
        'grouping' => '($a)',
        'array-construct' => 'array(1)',
        'keyword-args' => 'empty($a)',
        'short-array' => '[1]',
        'element' => '$a[0]',
        'dynamic-variable' => '${"a"}',
        'dynamic-member' => '$a->{"b"}',
        'match' => 'match ($a) { default => 1 }',
        'closure' => 'function () {}',
        'anonymous-class' => 'new class {}',
        'static-property' => 'A::$b',
        'class-constant' => 'A::B',
        'class-name' => 'A::class',
        'property' => '$a->b',
        'nullsafe-property' => '$a?->b',
    ];

    private const SUBSCRIPTABLE = [
        'variable',
        'name',
        'qualified-name',
        'fully-qualified-name',
        'relative-name',
        'single-quoted',
        'interpolated',
        'magic-class',
        'magic-dir',
        'magic-file',
        'magic-function',
        'magic-line',
        'magic-method',
        'magic-namespace',
        'magic-property',
        'magic-trait',
        'call',
        'grouping',
        'array-construct',
        'short-array',
        'element',
        'dynamic-variable',
        'dynamic-member',
        'anonymous-class',
        'static-property',
        'class-constant',
        'class-name',
        'property',
        'nullsafe-property',
    ];

    private const CALLABLE = [
        'variable',
        'name',
        'qualified-name',
        'fully-qualified-name',
        'relative-name',
        'single-quoted',
        'interpolated',
        'call',
        'grouping',
        'array-construct',
        'short-array',
        'element',
        'dynamic-variable',
        'dynamic-member',
        'anonymous-class',
        'static-property',
        'class-constant',
        'class-name',
        'property',
        'nullsafe-property',
    ];

    private const WRITABLE = [
        'variable',
        'element',
        'dynamic-variable',
        'dynamic-member',
        'static-property',
        'property',
    ];

    private const NOT_OPERAND_ENDS = [
        'if-brace' => "if (\$a) {\n}\n",
        'function-brace' => "function f()\n{\n}\n",
        'class-brace' => "class A\n{\n}\n",
        'switch-brace' => "switch (\$a) {\n}\n",
        'declare-paren' => 'declare(ticks=1) ',
        'semicolon' => '$x = 1; ',
    ];

    /** @return array<string, array{string, int, string, class-string}> */
    public static function provideAfterOperand() : array
    {
        $all = array_keys(self::OPERANDS);

        $forms = [
            ['minus', '$x = ', ' - 1;', '-', TBinaryMinus::class, $all],
            ['plus', '$x = ', ' + 1;', '+', TBinaryPlus::class, $all],
            [
                'bracket',
                '$x = ',
                '[0];',
                '[',
                TArrayElementOpeningBracket::class,
                self::SUBSCRIPTABLE,
            ],
            [
                'paren',
                '$x = ',
                '(1);',
                '(',
                TArgsOpeningParen::class,
                self::CALLABLE,
            ],
            ['increment', '', '++;', '++', TPostIncrement::class, self::WRITABLE],
            ['decrement', '', '--;', '--', TPostDecrement::class, self::WRITABLE],
        ];

        $cases = [];

        foreach ($forms as [$form, $before, $after, $operator, $class, $names]) {
            foreach ($names as $name) {
                $head = "<?php\n{$before}" . self::OPERANDS[$name];
                $pos = strlen($head) + (int) strpos($after, $operator);
                $code = "{$head}{$after}\n";
                $cases["{$form}-after-{$name}"] = [$code, $pos, $operator, $class];
            }
        }

        $cases['bracket-after-interpolated-element'] = [
            "<?php\n\$x = \"{\$a[0][1]}\";\n",
            18,
            '[',
            TEncapsedArrayElementOpeningBracket::class,
        ];

        return $cases;
    }

    /** @return array<string, array{string, int, string, class-string}> */
    public static function provideAfterNotOperand() : array
    {
        $forms = [
            ['minus', '-$b;', '-', TUnaryMinus::class],
            ['plus', '+$b;', '+', TUnaryPlus::class],
            ['bracket', '[$b] = $c;', '[', TArrayOpeningBracket::class],
            ['paren', '($f)();', '(', TExpressionOpeningParen::class],
            ['increment', '++$b;', '++', TPreIncrement::class],
            ['decrement', '--$b;', '--', TPreDecrement::class],
        ];

        $cases = [];

        foreach ($forms as [$form, $statement, $operator, $class]) {
            foreach (self::NOT_OPERAND_ENDS as $name => $before) {
                if ($form === 'paren' && $name === 'declare-paren') {
                    continue;
                }

                $pos = strlen("<?php\n{$before}");
                $code = "<?php\n{$before}{$statement}\n";
                $cases["{$form}-after-{$name}"] = [$code, $pos, $operator, $class];
            }
        }

        return $cases;
    }

    /** @return array<string, array{string, string}> */
    public static function provideStyle() : array
    {
        return [
            'call-on-single-quoted-string' => [
                <<<'CODE'
                <?php
                'strlen'($a, $b);
                CODE,
                <<<'EXPECT'
                <?php
                'strlen'($a, $b);

                EXPECT,
            ],
            'call-on-interpolated-string' => [
                <<<'CODE'
                <?php
                "{$f}"('a');
                CODE,
                <<<'EXPECT'
                <?php
                "{$f}"('a');

                EXPECT,
            ],
            'minus-after-magic-constant' => [
                <<<'CODE'
                <?php
                echo __LINE__ - 1;
                CODE,
                <<<'EXPECT'
                <?php
                echo __LINE__ - 1;

                EXPECT,
            ],
            'statements-after-block' => [
                <<<'CODE'
                <?php
                if ($a) {
                    $b = 1;
                }

                -$c;
                ++$d;
                CODE,
                <<<'EXPECT'
                <?php
                if ($a) {
                    $b = 1;
                }

                -$c;
                ++ $d;

                EXPECT,
            ],
        ];
    }

    /**
     * @param class-string $expect
     */
    #[DataProvider('provideAfterOperand')]
    #[DataProvider('provideAfterNotOperand')]
    public function testOperator(
        string $code,
        int $pos,
        string $operator,
        string $expect,
    ) : void
    {
        $parser = new Parser(new PlainFormat());

        foreach ($parser($code) as $token) {
            if ($token->pos === $pos && $token->text === $operator) {
                $this->assertInstanceOf($expect, $token);
                return;
            }
        }

        $this->fail("No {$operator} at {$pos} in {$code}");
    }

    #[DataProvider('provideStyle')]
    public function testStyle(string $code, string $expect) : void
    {
        $styler = new Styler(new DeclarationFormat());
        $this->assertSame($expect, $styler($code));
    }
}
