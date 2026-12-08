<?php
declare(strict_types=1);

namespace PhpStyler;

use PhpStyler\Format\DeclarationFormat;
use PhpStyler\Format\PlainFormat;
use PhpStyler\Token\TCatchContinuationBrace;
use PhpStyler\Token\TClassOpeningBrace;
use PhpStyler\Token\TDocComment;
use PhpStyler\Token\TDocCommentInList;
use PhpStyler\Token\TDocCommentInStatement;
use PhpStyler\Token\TDot;
use PhpStyler\Token\TFunction;
use PhpStyler\Token\TFunctionName;
use PhpStyler\Token\TFunctionOpeningBrace;
use PhpStyler\Token\TIfClosingBrace;
use PhpStyler\Token\TIfOpeningBrace;
use PhpStyler\Token\TReturnColon;
use PhpStyler\Token\TSplit;
use PhpStyler\Token\TSplitComma;
use PhpStyler\Token\TSplitListComma;
use PhpStyler\Token\TTrue;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class FormatStyleTest extends TestCase
{
    /**
     * @return array<string, array{string}>
     */
    public static function provideGroupedImportSpacing() : array
    {
        return [
            'group' => ['<?php use Foo\\{Bar, Baz} ?>'],
            'trailing-comma' => ['<?php use Foo\\{Bar, Baz,};'],
            'function-group' => ['<?php use function Foo\\{bar,} ?>'],
            'const-group' => ['<?php use const Foo\\{BAR} ?>'],
        ];
    }

    public function testNoOverrides() : void
    {
        $format = new PlainFormat();
        $parser = new Parser($format);
        $style = $parser->getStyle(TClassOpeningBrace::class);
        $this->assertNull($style->lineBreakBefore);
        $this->assertTrue($style->spaceBefore);
        $this->assertTrue($style->lineBreakAfter);
    }

    public function testConstructorOverrides() : void
    {
        $format = new PlainFormat(styles: [
            TClassOpeningBrace::class => [
                'lineBreakBefore' => null,
                'spaceBefore' => true,
            ],
        ]);

        $parser = new Parser($format);
        $style = $parser->getStyle(TClassOpeningBrace::class);
        $this->assertNull($style->lineBreakBefore);
        $this->assertTrue($style->spaceBefore);
        $this->assertTrue($style->lineBreakAfter);
    }

    public function testDefaults() : void
    {
        $format = new PlainFormat();
        $parser = new Parser($format);

        // classBracePosition default: 'same_line'
        $classStyle = $parser->getStyle(TClassOpeningBrace::class);
        $this->assertNull($classStyle->lineBreakBefore);
        $this->assertTrue($classStyle->spaceBefore);

        $ifStyle = $parser->getStyle(TIfOpeningBrace::class);
        $this->assertNull($ifStyle->lineBreakBefore);

        $dotStyle = $parser->getStyle(TDot::class);
        $this->assertNull($dotStyle->spaceBefore);

        $returnColonStyle = $parser->getStyle(TReturnColon::class);
        $this->assertTrue($returnColonStyle->spaceBefore);

        $trueStyle = $parser->getStyle(TTrue::class);
        $this->assertSame('strtolower', $trueStyle->case);

        // blankLineAfterBlock default: false
        $ifClosingStyle = $parser->getStyle(TIfClosingBrace::class);
        $this->assertNull($ifClosingStyle->blankLineAfter);
        $this->assertTrue($ifClosingStyle->lineBreakAfter);
    }

    public function testClassBraceSameLine() : void
    {
        $format = new PlainFormat(classBracePosition: 'same_line');
        $parser = new Parser($format);
        $style = $parser->getStyle(TClassOpeningBrace::class);
        $this->assertNull($style->lineBreakBefore);
        $this->assertTrue($style->spaceBefore);
    }

    public function testFunctionBraceSameLine() : void
    {
        $format = new PlainFormat(functionBracePosition: 'same_line');
        $parser = new Parser($format);
        $style = $parser->getStyle(TFunctionOpeningBrace::class);
        $this->assertNull($style->lineBreakBefore);
        $this->assertTrue($style->spaceBefore);
    }

    public function testControlBraceNextLine() : void
    {
        $format = new PlainFormat(controlBracePosition: 'next_line');
        $parser = new Parser($format);

        $ifStyle = $parser->getStyle(TIfOpeningBrace::class);
        $this->assertTrue($ifStyle->lineBreakBefore);

        $contStyle = $parser->getStyle(TCatchContinuationBrace::class);
        $this->assertNull($contStyle->spaceAfter);
        $this->assertTrue($contStyle->lineBreakAfter);
    }

    public function testKeywordCaseUpper() : void
    {
        $format = new PlainFormat(keywordCase: 'upper');
        $parser = new Parser($format);
        $style = $parser->getStyle(TTrue::class);
        $this->assertSame('strtoupper', $style->case);
    }

    public function testConcatenationSpacingFalse() : void
    {
        $format = new PlainFormat(concatenationSpacing: false);
        $parser = new Parser($format);
        $style = $parser->getStyle(TDot::class);
        $this->assertFalse($style->spaceBefore);
        $this->assertFalse($style->spaceAfter);
    }

    public function testReturnTypeColonSpacingFalse() : void
    {
        $format = new PlainFormat(returnTypeColonSpacing: false);
        $parser = new Parser($format);
        $style = $parser->getStyle(TReturnColon::class);
        $this->assertFalse($style->spaceBefore);
    }

    public function testBlankLineAfterBlockFalse() : void
    {
        $format = new PlainFormat(blankLineAfterBlock: false);
        $parser = new Parser($format);
        $style = $parser->getStyle(TIfClosingBrace::class);
        $this->assertNull($style->blankLineAfter);
        $this->assertTrue($style->lineBreakAfter);
    }

    public function testStyleReachesSubclassesThatLeaveItsKeysUnset() : void
    {
        $format = new PlainFormat(styles: [
            TDocComment::class => ['spaceAfter' => true],
        ]);

        $parser = new Parser($format);
        $this->assertTrue($parser->getStyle(TDocComment::class)->spaceAfter);
        $this->assertTrue($parser->getStyle(TDocCommentInList::class)->spaceAfter);

        $this->assertTrue(
            $parser->getStyle(TDocCommentInStatement::class)->spaceAfter,
        );
    }

    public function testSubclassStyleOverridesItsParentKeyByKey() : void
    {
        $format = new PlainFormat(styles: [
            TDocComment::class => ['spaceAfter' => true, 'spaceBefore' => true],
            TDocCommentInStatement::class => ['spaceAfter' => false],
        ]);

        $parser = new Parser($format);
        $style = $parser->getStyle(TDocCommentInStatement::class);
        $this->assertFalse($style->spaceAfter);
        $this->assertTrue($style->spaceBefore);
        $this->assertTrue($style->lineBreakBefore);
        $this->assertNull($style->blankLineBefore);
        $this->assertNull($style->blankLineAfter);
    }

    public function testNearestClassWinsKeyByKey() : void
    {
        $format = new PlainFormat(styles: [
            TSplit::class => ['spaceAfter' => true, 'spaceBefore' => true],
            TSplitComma::class => ['spaceAfter' => false],
        ]);

        $parser = new Parser($format);
        $style = $parser->getStyle(TSplitListComma::class);
        $this->assertFalse($style->spaceAfter);
        $this->assertTrue($style->spaceBefore);
    }

    public function testDocblockVariantsTakeNoBlankLinesFromTheirParent() : void
    {
        $parser = new Parser(new PlainFormat());

        foreach ([
            TDocCommentInList::class,
            TDocCommentInStatement::class,
        ] as $class) {
            $style = $parser->getStyle($class);
            $this->assertNull($style->blankLineBefore);
            $this->assertNull($style->blankLineAfter);
        }
    }

    public function testFunctionStylesReachMagicMethods() : void
    {
        $styler = new Styler(
            new DeclarationFormat(styles: [
                TFunction::class => ['case' => 'strtoupper'],
                TFunctionName::class => ['spaceAfter' => true],
            ]),
        );

        $code = <<<'CODE'
        <?php
        class A
        {
            public function __construct()
            {
            }

            public function foo()
            {
            }
        }
        CODE;

        $expect = <<<'EXPECT'
        <?php
        class A
        {
            public FUNCTION __construct ()
            {
            }

            public FUNCTION foo ()
            {
            }
        }

        EXPECT;

        $this->assertSame($expect, $styler($code));
    }

    #[DataProvider('provideGroupedImportSpacing')]
    public function testGroupedImportSpacing(string $code) : void
    {
        $styler = new Styler(new PlainFormat());
        $this->assertSame($code . "\n", $styler($code));
    }
}
