<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class TBlankLineTest extends TestCase
{
    /** @return array<string, array{0: AToken[], 1: bool}> */
    public static function provideMayFollow() : array
    {
        return [
            'at-start' => [[], true],
            'after-statement' => [
                [
                    new TSemicolon(ord(';'), ';'),
                    new TLineBreak(AToken::SYNTHETIC, ''),
                ],
                true,
            ],
            'after-comment' => [
                [
                    new TCommentSlashed(T_COMMENT, '// c'),
                    new TLineBreak(T_WHITESPACE, "\n"),
                ],
                true,
            ],
            'after-blank-line' => [
                [
                    new TSemicolon(ord(';'), ';'),
                    new TLineBreak(AToken::SYNTHETIC, ''),
                    new TBlankLine(AToken::SYNTHETIC, ''),
                    new TLineBreak(AToken::SYNTHETIC, ''),
                ],
                false,
            ],
            'after-parsed-blank-line' => [
                [
                    new TBlankLine(T_WHITESPACE, "\n\n"),
                    new TSpace(T_WHITESPACE, ' '),
                ],
                false,
            ],
            'after-opening-brace' => [
                [
                    new TBlockOpeningBrace(ord('{'), '{'),
                    new TLineBreak(AToken::SYNTHETIC, ''),
                ],
                false,
            ],
            'after-case-colon' => [[new TCaseColon(ord(':'), ':')], false],
            'blank-line-before-statement' => [
                [
                    new TBlankLine(AToken::SYNTHETIC, ''),
                    new TSemicolon(ord(';'), ';'),
                ],
                true,
            ],
            'blank-line-before-synthetic-statement' => [
                [
                    new TBlankLine(AToken::SYNTHETIC, ''),
                    new TLineBreak(AToken::SYNTHETIC, ''),
                    new TUse(AToken::SYNTHETIC, 'use'),
                    new TSemicolon(AToken::SYNTHETIC, ';'),
                    new TLineBreak(AToken::SYNTHETIC, ''),
                ],
                true,
            ],
            'after-split-and-indent-markers' => [
                [
                    new TBlockOpeningBrace(ord('{'), '{'),
                    new TIndentIncrement(AToken::SYNTHETIC, ''),
                    new TSplitComma(AToken::SYNTHETIC, ''),
                ],
                false,
            ],
        ];
    }

    /**
     * @param AToken[] $tokens
     */
    #[DataProvider('provideMayFollow')]
    public function testMayFollow(array $tokens, bool $expect) : void
    {
        $this->assertSame($expect, TBlankLine::mayFollow($tokens));
    }

    public function testAppendTo() : void
    {
        $tokens = [new TSemicolon(ord(';'), ';')];
        TBlankLine::appendTo($tokens);
        $this->assertCount(3, $tokens);
        $this->assertInstanceOf(TBlankLine::class, $tokens[1]);
        $this->assertInstanceOf(TLineBreak::class, $tokens[2]);
    }

    public function testAppendToSkipsWhereNoneMayFollow() : void
    {
        $tokens = [new TBlockOpeningBrace(ord('{'), '{')];
        TBlankLine::appendTo($tokens);
        $this->assertCount(1, $tokens);
    }
}
