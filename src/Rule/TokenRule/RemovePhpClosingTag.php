<?php
declare(strict_types=1);

namespace PhpStyler\Rule\TokenRule;

use PhpStyler\Token\AToken;
use PhpStyler\Token\TPhpClosingTag;
use PhpStyler\Token\TSemicolon;
use PhpStyler\Token\TSpace;

class RemovePhpClosingTag extends ATokenRule
{
    /**
     * @param AToken[] $tokens
     * @return AToken[]
     */
    public function apply(array $tokens) : array
    {
        $count = count($tokens);

        if ($count === 0) {
            return $tokens;
        }

        // find last non-whitespace token
        for ($i = $count - 1; $i >= 0; $i --) {
            $token = $tokens[$i];

            if ($token->isIgnorable()) {
                continue;
            }

            if ($token instanceof TPhpClosingTag) {
                // remove from this index to end
                return $this->endLastStatement(
                    array_slice($tokens, 0, $i),
                    $token->statementEnd ?? new TSemicolon(ord(';'), ';'),
                );
            }

            break;
        }

        return $tokens;
    }

    /**
     * @param AToken[] $tokens
     * @return AToken[]
     */
    private function endLastStatement(array $tokens, AToken $end) : array
    {
        while (end($tokens) instanceof TSpace) {
            array_pop($tokens);
        }

        for ($i = count($tokens) - 1; $i >= 0; $i --) {
            if ($tokens[$i]->endsStatement()) {
                break;
            }

            if (! $tokens[$i]->isIgnorable()) {
                array_splice($tokens, $i + 1, 0, [$end]);
                break;
            }
        }

        return $tokens;
    }
}
