<?php
declare(strict_types=1);

namespace PhpStyler;

use PhpStyler\Format\DeclarationFormat;
use PhpStyler\Token\AToken;
use PhpStyler\Token\TArgsClosingParen;
use PhpStyler\Token\TArgsOpeningParen;
use PhpStyler\Token\TArrayOpeningBracket;
use PhpStyler\Token\TBlankLine;
use PhpStyler\Token\TExpressionOpeningParen;
use PhpStyler\Token\TSpace;
use PhpStyler\Token\TSplitAddition;
use PhpStyler\Token\TSplitComma;
use PhpStyler\Token\TVariable;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class LineTest extends TestCase
{
    public function testFirstContentTokenReturnsNullForWhitespaceOnlyLine() : void
    {
        $line = new Line([new TSpace(AToken::SYNTHETIC, ' ')], 0, '', 0);
        $this->assertNull($line->firstContentToken());
    }

    public function testLastContentTokenReturnsNullForWhitespaceOnlyLine() : void
    {
        $line = new Line([new TSpace(AToken::SYNTHETIC, ' ')], 0, '', 0);
        $this->assertNull($line->lastContentToken());
    }

    public function testLastContentIndexReturnsZeroForWhitespaceOnlyLine() : void
    {
        $line = new Line([new TSpace(AToken::SYNTHETIC, ' ')], 0, '', 0);
        $this->assertSame(0, $line->lastContentIndex());
    }

    public function testFindTopLevelCommasIsEmptyForWhitespaceOnlyLine() : void
    {
        $line = new Line([new TSpace(AToken::SYNTHETIC, ' ')], 0, '', 0);
        $this->assertSame([], $line->findTopLevelCommas());
    }

    public function testEachOpenerSkipsAnOpenerWhoseCloserIsInNoLine() : void
    {
        $dangling = new TArgsOpeningParen(ord('('), '(');
        AToken::pair($dangling, new TArgsClosingParen(ord(')'), ')'));
        $opener = new TArgsOpeningParen(ord('('), '(');
        $closer = new TArgsClosingParen(ord(')'), ')');
        AToken::pair($opener, $closer);
        $lines = [new Line([$dangling, $opener, $closer])];

        $actual = iterator_to_array(
            Line::eachOpener($lines, Line::buildTokenLineMap($lines)),
            false,
        );

        $this->assertSame([[0, 1, 0, $opener, $closer]], $actual);
    }

    /** @return array<string, array{string, int, bool}> */
    public static function provideChainsBefore() : array
    {
        return [
            'chain-to-opener' => ['$a->b()->c(1);', 2, true],
            'first-link-only' => ['$this->c(1);', 1, false],
            'operator-after-chain' => ['$a->b()->c() . foo(1);', 3, false],
            'chain-inside-closed-bracket' => ['foo($a->b()->c())[0];', 4, false],
            'chain-outside-enclosing-bracket' => ['$a->b()->c((1));', 3, false],
        ];
    }

    #[DataProvider('provideChainsBefore')]
    public function testChainsBefore(string $code, int $nth, bool $expect) : void
    {
        $styler = new Styler(new DeclarationFormat());
        $line = $styler->assemble($styler->parse("<?php\n{$code}"))[1];
        $openers = array_keys(
            array_filter($line->getTokens(), fn (AToken $token) => $token->isOpener()),
        );

        $this->assertSame($expect, $line->chainsBefore($openers[$nth - 1]));
    }

    public function testStartsWithContinuationOnlyAtAContinuingSplit() : void
    {
        $value = new TVariable(T_VARIABLE, '$b');
        $addition = new Line([new TSplitAddition(AToken::SYNTHETIC, ''), $value]);
        $comma = new Line([new TSplitComma(AToken::SYNTHETIC, ''), $value]);
        $plain = new Line([$value]);

        $this->assertTrue($addition->startsWithContinuation());
        $this->assertFalse($comma->startsWithContinuation());
        $this->assertFalse($plain->startsWithContinuation());
    }

    public function testSliceTakesTheExpandedFlagItIsGiven() : void
    {
        $line = new Line([new TVariable(T_VARIABLE, '$a')], 2);
        $line->isExpanded = true;
        $this->assertFalse($line->slice(0, null, 3, false)->isExpanded);

        $line->isExpanded = false;
        $this->assertTrue($line->slice(0, null, 3, true)->isExpanded);
    }

    public function testIsExpandedInsideBracketsThatHoldNoList() : void
    {
        $args = new TArgsOpeningParen(ord('('), '(');
        $array = new TArrayOpeningBracket(ord('['), '[');
        $expression = new TExpressionOpeningParen(ord('('), '(');

        $this->assertFalse(Line::isExpandedInside($args));
        $this->assertFalse(Line::isExpandedInside($array));
        $this->assertTrue(Line::isExpandedInside($expression));
    }

    /**
     * @param int[] $indents
     * @return Line[]
     */
    private function linesAt(array $indents) : array
    {
        $lines = [];

        foreach ($indents as $indent) {
            $lines[] = new Line([new TVariable(T_VARIABLE, '$a')], $indent);
        }

        return $lines;
    }

    /**
     * @param Line[] $lines
     * @return int[]
     */
    private function indentsOf(array $lines) : array
    {
        return array_map(fn (Line $line) => $line->indent, $lines);
    }

    public function testShiftByMovesEveryLine() : void
    {
        $lines = $this->linesAt([1, 3]);
        Line::shiftBy($lines, 2);
        $this->assertSame([3, 5], $this->indentsOf($lines));

        Line::shiftBy($lines, -1);
        $this->assertSame([2, 4], $this->indentsOf($lines));
    }

    public function testShiftToLandsTheFirstLineOnTheTarget() : void
    {
        $lines = $this->linesAt([2, 4]);
        Line::shiftTo($lines, 3, 0);
        $this->assertSame([3, 5], $this->indentsOf($lines));
    }

    public function testShiftToMovesNoLessThanTheFloor() : void
    {
        $lines = $this->linesAt([2, 4]);
        Line::shiftTo($lines, 1, 0);
        $this->assertSame([2, 4], $this->indentsOf($lines));

        Line::shiftTo($lines, 1, 1);
        $this->assertSame([3, 5], $this->indentsOf($lines));
    }

    public function testShiftToAnchorsPastBlankLinesButMovesThem() : void
    {
        $blank = new Line([new TBlankLine(AToken::SYNTHETIC, "\n\n")], 0);
        $lines = [$blank, ...$this->linesAt([2])];
        Line::shiftTo($lines, 3, 0);
        $this->assertSame([1, 3], $this->indentsOf($lines));

        $lines = [$blank];
        Line::shiftTo($lines, 9, 1);
        $this->assertSame([2], $this->indentsOf($lines));
    }

    public function testBlankTakesTheIndentStringsOfItsReference() : void
    {
        $ref = new Line([new TVariable(T_VARIABLE, '$a')], 2, "\t", 8);
        $blank = Line::blank($ref);
        $this->assertTrue($blank->isBlank());
        $this->assertSame(0, $blank->indent);
        $this->assertSame("\t", $blank->indentStr);
        $this->assertSame(8, $blank->indentLen);
        $this->assertSame('', $blank->render());
    }
}
