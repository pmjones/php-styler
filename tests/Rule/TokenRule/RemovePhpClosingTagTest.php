<?php
declare(strict_types=1);

namespace PhpStyler\Rule\TokenRule;

use PhpStyler\Format\DeclarationFormat;
use PhpStyler\Rule\LineRule\RemoveTrailingBlankLines;
use PhpStyler\Styler;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class RemovePhpClosingTagTest extends TestCase
{
    /** @return array<string, array{0: string, 1: string}> */
    public static function provide() : array
    {
        return [
            'trailing-tag-removed' => [
                '<?php $x = 1; ?>',
                <<<'EXPECT'
                <?php $x = 1;

                EXPECT,
            ],
            'implied-import-end-sorts-and-drops-unused' => [
                <<<'CODE'
                <?php
                /** @see Zed */
                use Foo\Zed;
                use Foo\Bar ?>
                CODE,
                <<<'EXPECT'
                <?php

                /** @see Zed */

                EXPECT,
            ],
            'implied-semicolon-kept' => [
                '<?php phpinfo() ?>',
                <<<'EXPECT'
                <?php phpinfo();

                EXPECT,
            ],
            'implied-semicolon-kept-before-comment' => [
                '<?php phpinfo() // info?>',
                <<<'EXPECT'
                <?php phpinfo(); // info

                EXPECT,
            ],
            'implied-semicolon-after-closure' => [
                '<?php $f = function () {} ?>',
                "<?php \$f = function () {\n};\n",
            ],
            'implied-semicolon-after-match' => [
                '<?php $x = match ($a) { default => 1 } ?>',
                "<?php \$x = match (\$a) {\n    default => 1\n};\n",
            ],
            'implied-semicolon-after-anonymous-class' => [
                '<?php $o = new class {} ?>',
                "<?php \$o = new class {\n};\n",
            ],
            'implied-semicolon-after-dynamic-member' => [
                '<?php echo $a->{$b} ?>',
                "<?php echo \$a->{\$b};\n",
            ],
            'implied-semicolon-after-block' => [
                '<?php if ($a) {} ?>',
                "<?php if (\$a) {\n}\n",
            ],
            'nothing-to-end' => [
                '<?php ?>',
                <<<'EXPECT'
                <?php

                EXPECT,
            ],
            'nothing-to-end-after-html' => [
                "<p>x</p>\n<?php /* c */ ?>",
                "<p>x</p>\n<?php /* c */\n",
            ],
            'docblock-after-last-closing-tag-kept' => [
                "<?php echo 1; ?>\n<?php /** a */\n",
                "<?php echo 1; ?>\n<?php /** a */\n",
            ],
            'comment-after-last-closing-tag-kept' => [
                "<?php echo 1; ?>\n<?php\n// b\n",
                "<?php echo 1; ?>\n<?php\n// b\n",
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
            new DeclarationFormat(rules: [
                RemovePhpClosingTag::class,
                RemoveTrailingBlankLines::class,
            ]),
        );

        $actual = $styler($code);
        $this->assertSame($expect, $actual);
    }
}
