<?php
declare(strict_types=1);

namespace PhpStyler;

use PhpStyler\Token\AnEncapsedStringOpening;
use PhpStyler\Token\AToken;
use PhpStyler\Token\TIndentDecrement;
use PhpStyler\Token\TIndentIncrement;
use PhpStyler\Token\TLineBreak;

class Assembler
{
    /**
     * @var Line[]
     */
    private array $lines = [];

    private int $indent = 0;

    private Line $line;

    public function __construct(
        private LineFactory $lineFactory = new LineFactory(),
    ) {
    }

    /**
     * @param AToken[] $tokens
     * @return Line[]
     */
    public function assemble(array $tokens) : array
    {
        $this->lines = [];
        $this->indent = 0;
        $this->line = $this->lineFactory->new();
        $this->markInterpolated($tokens);

        foreach ($tokens as $token) {
            $this->assembleToken($token);
        }

        $this->flushLine();
        return $this->lines;
    }

    /**
     * Marks each token inside a string, as text or as interpolated code, so
     * that no split falls there.
     *
     * @param AToken[] $tokens
     */
    private function markInterpolated(array $tokens) : void
    {
        $closers = [];

        foreach ($tokens as $token) {
            if (end($closers) === $token) {
                array_pop($closers);
            }

            $token->interpolated = $closers !== [];

            if (
                $token instanceof AnEncapsedStringOpening
                && $token->closingToken !== null
            ) {
                $closers[] = $token->closingToken;
            }
        }
    }

    private function assembleToken(AToken $token) : void
    {
        if ($token instanceof TIndentIncrement) {
            $this->indent ++;
            return;
        }

        if ($token instanceof TIndentDecrement) {
            $this->indent --;
            return;
        }

        if ($token instanceof TLineBreak) {
            $this->flushLine();
            return;
        }

        if (! $this->line->hasTokens()) {
            $this->line->indent = $this->indent;
        }

        $this->line->addToken($token);
    }

    private function flushLine() : void
    {
        if (! $this->line->hasTokens()) {
            return;
        }

        $this->addLine($this->line);
        $this->line = $this->lineFactory->new();
    }

    private function addLine(Line $line) : void
    {
        // @codeCoverageIgnoreStart
        // defensive: the first assembled line always contains a PHP open tag
        if ($line->isBlank() && $this->lines === []) {
            return;
        }

        // @codeCoverageIgnoreEnd

        $this->lines[] = $line;
    }
}
