<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Format\DeclarationFormat;
use PhpStyler\Rule\LineRule\RemoveTrailingBlankLines;
use PhpStyler\Styler;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class TPhpClosingTagRemovedTest extends TestCase
{
    /** @return array<string, array{0: string, 1: string}> */
    public static function provide() : array
    {
        return [
            'remove-closing-tag' => [
                <<<'CODE'
                <?php
                $x = 1;
                ?>
                CODE,
                <<<'EXPECT'
                <?php
                $x = 1;

                EXPECT,
            ],
            'implied-semicolon-kept' => [
                "<?php if (\$a): ?>\nx\n<?php endif ?>",
                "<?php if (\$a): ?>\nx\n<?php endif;\n",
            ],
            'implied-semicolon-ends-echo' => [
                '<?php echo $a ?>',
                "<?php echo \$a;\n",
            ],
            'implied-semicolon-ends-braceless-body' => [
                '<?php if ($a) foo() ?>',
                "<?php if (\$a) {\n    foo();\n}\n",
            ],
            'no-closing-tag' => [
                <<<'CODE'
                <?php
                $x = 1;
                CODE,
                <<<'EXPECT'
                <?php
                $x = 1;

                EXPECT,
            ],
        ];
    }

    #[DataProvider('provide')]
    public function test(string $code, string $expect) : void
    {
        $styler = new Styler(
            new DeclarationFormat(
                parseAs: [TPhpClosingTag::class => TPhpClosingTagRemoved::class],
                rules: [RemoveTrailingBlankLines::class],
            ),
        );

        $actual = $styler($code);
        $this->assertSame($expect, $actual);
    }
}
