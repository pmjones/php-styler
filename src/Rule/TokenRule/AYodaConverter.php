<?php
declare(strict_types=1);

namespace PhpStyler\Rule\TokenRule;

use PhpStyler\Token\AToken;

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
