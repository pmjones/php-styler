<?php
declare(strict_types=1);

namespace PhpStyler;

use PhpStyler\Rule\LineRule\MergeParenBrace;
use PhpStyler\Rule\LineRule\RemoveTrailingBlankLines;
use PhpStyler\Rule\TokenRule\MergeParenBracket;
use PhpStyler\Rule\TokenRule\NormalizeTrailingCommas;
use PhpStyler\TestFormat;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ExamplesTest extends TestCase
{
    use SkipsNewerSyntax;

    /** @return array<string, array{string}> */
    public static function provideExample() : array
    {
        $provide = [];
        $sourceFiles = glob(__DIR__ . '/Examples/*.php') ?: [];

        foreach ($sourceFiles as $sourceFile) {
            $key = ltrim((string) strrchr($sourceFile, '/'), '/');

            $provide[$key] = [$sourceFile];
        }

        return $provide;
    }

    private Styler $styler;

    protected function setUp() : void
    {
        $this->styler = new Styler(
            new TestFormat(
                rules: [
                    MergeParenBracket::class,
                    MergeParenBrace::class,
                    NormalizeTrailingCommas::class,
                    RemoveTrailingBlankLines::class,
                ],
            ),
        );
    }

    #[DataProvider('provideExample')]
    public function testExample(string $sourceFile) : void
    {
        $source = (string) file_get_contents($sourceFile);
        $this->skipIfNewerSyntax($source);
        $actual = ($this->styler)($source);
        $this->assertSame($source, $actual);
    }
}
