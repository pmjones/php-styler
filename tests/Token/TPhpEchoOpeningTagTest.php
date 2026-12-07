<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Format\DeclarationFormat;
use PhpStyler\Styler;
use PHPUnit\Framework\Attributes\DataProvider;

class TPhpEchoOpeningTagTest extends TTestCase
{
    /**
     * @inheritdoc
     */
    public static function provide() : array
    {
        /** @php-styler-expansive */
        return [
            'basic' => [
                '<?= $foo ?>',
                [
                    TPhpEchoOpeningTag::class,
                    TVariable::class,
                    TPhpClosingTag::class,
                ],
            ],
            'echo-with-trailing-content' => [
                '<?= $foo ?> trailing',
                [
                    TPhpEchoOpeningTag::class,
                    TVariable::class,
                    TPhpClosingTagContinuation::class,
                    TInlineHtml::class,
                ],
            ],
            'echo-stmt-with-closing-tag' => [
                '<?php echo $foo ?> trailing',
                [
                    TPhpOpeningTagInline::class,
                    TEcho::class,
                    TVariable::class,
                    TPhpClosingTagContinuation::class,
                    TInlineHtml::class,
                ],
            ],
        ];
    }

    /** @return array<string, array{0: string, 1: string}> */
    public static function provideStyle() : array
    {
        return [
            'space-after-tag-at-start' => ["<?= \$a ?>\n", "<?= \$a;\n"],
            'space-after-tag-after-closing-tag' => [
                "<p><?php echo 1; ?><?= \$a ?></p>\n",
                "<p><?php echo 1; ?><?= \$a ?></p>\n",
            ],
        ];
    }

    #[DataProvider('provideStyle')]
    public function testStyle(string $code, string $expect) : void
    {
        $styler = new Styler(new DeclarationFormat());
        $this->assertSame($expect, $styler($code));
    }
}
