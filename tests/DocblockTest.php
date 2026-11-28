<?php
declare(strict_types=1);

namespace PhpStyler;

use PhpStyler\Format\PlainFormat;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class DocblockTest extends TestCase
{
    public function testParseDoubleStar() : void
    {
        $doc = Docblock::parse("/** hello */");
        $this->assertSame('hello', $doc->text);
        $this->assertSame([], $doc->tags);
    }

    public function testParseSlashStar() : void
    {
        $doc = Docblock::parse("/* hello */");
        $this->assertSame('hello', $doc->text);
    }

    public function testParseDoubleSlash() : void
    {
        $doc = Docblock::parse("// hello");
        $this->assertSame('hello', $doc->text);
    }

    public function testParseHash() : void
    {
        $doc = Docblock::parse("# hello");
        $this->assertSame('hello', $doc->text);
    }

    public function testParseNakedText() : void
    {
        $doc = Docblock::parse("naked text");
        $this->assertSame('naked text', $doc->text);
    }

    public function testConstructor() : void
    {
        $tag = new DocblockTag('@param', '$x int');
        $doc = new Docblock('some text', [$tag]);
        $this->assertSame('some text', $doc->text);
        $this->assertSame([$tag], $doc->tags);
    }

    public function testMultilineDoublestar() : void
    {
        $doc = Docblock::parse("/**\n * line one\n * line two\n */");
        $this->assertSame("line one\nline two", $doc->text);
    }

    public function testWithTags() : void
    {
        $doc = Docblock::parse("/**\n * summary\n *\n * @param int \$x\n */");
        $this->assertStringContainsString('summary', $doc->text);
        $this->assertNotEmpty($doc->tags);
    }

    public function testHasTag() : void
    {
        $doc = Docblock::parse("/**\n * see @foo\n * @bar-baz\n */");
        $this->assertTrue($doc->hasTag('bar-baz'));
        $this->assertFalse($doc->hasTag('bar'));
        $this->assertFalse($doc->hasTag('foo'));
    }

    /** @return array<string, array{string, bool, bool}> */
    public static function provideAnnotationScopes() : array
    {
        return [
            'phpstan-ignore' => ['// @phpstan-ignore a.b', true, true],
            'phpstan-ignore-line' => ['// @phpstan-ignore-line', true, false],
            'phpstan-ignore-next-line' => ['/** @phpstan-ignore-next-line */', false, true],
            'code-coverage-ignore' => ['# @codeCoverageIgnore', true, false],
            'code-coverage-ignore-start' => ['// @codeCoverageIgnoreStart', false, false],
            'coding-standards-ignore-line' => ['// @codingStandardsIgnoreLine', true, true],
            'phpcs-ignore' => ['// phpcs:ignore Generic.Foo', true, true],
            'phpcs-ignore-file' => ['// phpcs:ignoreFile', false, false],
            'phpcs-disable' => ['// phpcs:disable', false, false],
            'phpcs-not-first' => ['// see phpcs:ignore', false, false],
            'var' => ['/** @var Foo $foo */', false, false],
            'not-first' => ['// see @phpstan-ignore', false, false],
            'phpcs-ignore-on-later-line' => ["/*\n * note\n * phpcs:ignore\n */", true, true],
        ];
    }

    #[DataProvider('provideAnnotationScopes')]
    public function testAnnotationScopes(
        string $comment,
        bool $coversSameLine,
        bool $coversNextLine,
    ) : void
    {
        $annotationScopes = (new PlainFormat())->annotationScopes;
        $doc = Docblock::parse($comment);
        $this->assertSame($coversSameLine, $doc->coversSameLine($annotationScopes));
        $this->assertSame($coversNextLine, $doc->coversNextLine($annotationScopes));
    }

    public function testCustomAnnotationScopes() : void
    {
        $annotationScopes = [
            '@tool-ignore' => ['same_line'],
            'tool:skip' => ['next_line'],
            '@phpstan-ignore' => [],
        ];

        $doc = Docblock::parse('// @tool-ignore');
        $this->assertTrue($doc->coversSameLine($annotationScopes));
        $this->assertFalse($doc->coversNextLine($annotationScopes));

        $doc = Docblock::parse('// tool:skip all');
        $this->assertFalse($doc->coversSameLine($annotationScopes));
        $this->assertTrue($doc->coversNextLine($annotationScopes));

        $doc = Docblock::parse('// tool:skipped');
        $this->assertFalse($doc->coversNextLine($annotationScopes));

        $doc = Docblock::parse('// @phpstan-ignore a.b');
        $this->assertFalse($doc->coversSameLine($annotationScopes));
        $this->assertFalse($doc->coversNextLine($annotationScopes));
    }
}
