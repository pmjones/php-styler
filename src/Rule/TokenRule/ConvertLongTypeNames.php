<?php
declare(strict_types=1);

namespace PhpStyler\Rule\TokenRule;

use PhpStyler\Token\AToken;
use PhpStyler\Token\ATypeContinuation;
use PhpStyler\Token\ATypeOpener;
use PhpStyler\Token\TBool;
use PhpStyler\Token\TCatchClosingParen;
use PhpStyler\Token\TCatchOpeningParen;
use PhpStyler\Token\TFloat;
use PhpStyler\Token\TInt;
use PhpStyler\Token\TIntersection;
use PhpStyler\Token\TUnqualifiedName;
use PhpToken;

class ConvertLongTypeNames extends ATokenRule
{
    private const SHORT = [
        'boolean' => TBool::class,
        'double' => TFloat::class,
        'integer' => TInt::class,
        'real' => TFloat::class,
    ];

    /**
     * @param AToken[] $tokens
     * @return AToken[]
     */
    public function apply(array $tokens) : array
    {
        $tokens = array_values($tokens);
        $prev = null;
        $inCatch = false;

        foreach ($tokens as $i => $token) {
            if ($token->isIgnorable()) {
                continue;
            }

            $inCatch = match (true) {
                $token instanceof TCatchOpeningParen => true,
                $token instanceof TCatchClosingParen => false,
                default => $inCatch,
            };

            $short = $token instanceof TUnqualifiedName
                ? self::SHORT[strtolower($token->text)] ?? null
                : null;

            if (
                $short !== null
                && $token->style !== null
                && ! $inCatch
                && $this->opensType($prev)
                && ! $this->nextIsIntersection($tokens, $i)
            ) {
                $source = new PhpToken(
                    $token->id,
                    $token->text,
                    $token->line,
                    $token->pos,
                );

                $tokens[$i] = AToken::new($source, $short, $token->style);
            }

            $prev = $token;
        }

        return $tokens;
    }

    private function opensType(?AToken $prev) : bool
    {
        return ($prev instanceof ATypeOpener || $prev instanceof ATypeContinuation)
            && ! $prev instanceof TIntersection;
    }

    /**
     * @param AToken[] $tokens
     */
    private function nextIsIntersection(array $tokens, int $i) : bool
    {
        $next = $i + 1;

        while (isset($tokens[$next]) && $tokens[$next]->isIgnorable()) {
            $next ++;
        }

        return ($tokens[$next] ?? null) instanceof TIntersection;
    }
}
