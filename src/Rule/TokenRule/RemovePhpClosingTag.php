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
                return $this->endLastStatement(array_slice($tokens, 0, $i));
            }

            break;
        }

        return $tokens;
    }

    /**
     * @param AToken[] $tokens
     * @return AToken[]
     */
    private function endLastStatement(array $tokens) : array
    {
        while (end($tokens) instanceof TSpace) {
            array_pop($tokens);
        }

        $last = $this->findPrevContent($tokens);

        if (
            $last === null
            || in_array($tokens[$last]->text, [';', '}'], true)
            || str_starts_with($tokens[$last]->text, '<?')
        ) {
            return $tokens;
        }

        array_splice($tokens, $last + 1, 0, [new TSemicolon(ord(';'), ';')]);

        return $tokens;
    }
}
