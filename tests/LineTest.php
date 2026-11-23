<?php
declare(strict_types=1);

namespace PhpStyler;

use PhpStyler\Token\AToken;
use PhpStyler\Token\TArgsClosingParen;
use PhpStyler\Token\TArgsOpeningParen;
use PhpStyler\Token\TSpace;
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
}
