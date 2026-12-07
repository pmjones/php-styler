<?php
declare(strict_types=1);

namespace PhpStyler\Rule\TokenRule;

use PhpStyler\Token\AToken;
use PhpStyler\Token\TSpace;

abstract class AYodaConverter extends ATokenRule
{
    private const LOOSER = [
        ',',
        ';',
        '?',
        ':',
        '=>',
        '&&',
        '||',
        '??',
        '&',
        '|',
        '^',
        'and',
        'or',
        'xor',
    ];

    private const OPENERS = [
        '(',
        '[',
        '{',
        '=',
        '+=',
        '-=',
        '*=',
        '/=',
        '.=',
        '%=',
        '**=',
        '??=',
        '&=',
        '|=',
        '^=',
        '<<=',
        '>>=',
        'case',
        'echo',
        'print',
        'return',
        'yield',
    ];

    private const CLOSERS = [')', ']', '}', '?>'];

    /**
     * The tokens other than spaces between the left operand and the
     * operator, such as a split marker, which stay before the operator when
     * the operands swap.
     *
     * @param AToken[] $tokens
     * @return AToken[]
     */
    protected function keptBetween(array $tokens) : array
    {
        return array_filter(
            $tokens,
            fn (AToken $token) => ! $token instanceof TSpace,
        );
    }

    /**
     * The comments between an operator and the operand after it, each with
     * a space after it, which stay after the operator when the operands
     * swap.
     *
     * @param AToken[] $tokens
     * @return AToken[]
     */
    protected function keptAfter(array $tokens) : array
    {
        $kept = [];

        foreach ($this->keptBetween($tokens) as $token) {
            $kept[] = $token;
            $kept[] = new TSpace(AToken::SYNTHETIC, ' ');
        }

        return $kept;
    }

    /**
     * @param AToken[] $tokens
     */
    protected function startsOperand(array $tokens, int $idx) : bool
    {
        $prevIdx = $this->findPrevContent(array_slice($tokens, 0, $idx));

        return $prevIdx !== null
            && $this->bindsLooser($tokens[$prevIdx], self::OPENERS);
    }

    /**
     * @param AToken[] $tokens
     */
    protected function endsOperand(array $tokens, int $idx, int $count) : bool
    {
        $nextIdx = $this->findNextContent($tokens, $idx + 1, $count);

        return $nextIdx !== null
            && $this->bindsLooser($tokens[$nextIdx], self::CLOSERS);
    }

    /**
     * @param string[] $bounds
     */
    private function bindsLooser(AToken $token, array $bounds) : bool
    {
        $text = strtolower($token->text);

        return in_array($text, self::LOOSER, true)
            || in_array($text, $bounds, true);
    }
}
