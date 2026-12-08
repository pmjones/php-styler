<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TBlankLine extends AToken implements ALineBreaking
{
    /**
     * Whether a blank line may come after these tokens: not after another
     * blank line, nor after an opening brace or colon, passing over the
     * tokens that print only whitespace, as line breaks, spaces, and split
     * and indent markers do.
     *
     * @param AToken[] $tokens
     */
    public static function mayFollow(array $tokens) : bool
    {
        for ($i = count($tokens) - 1; $i >= 0; $i --) {
            $token = $tokens[$i];

            if ($token instanceof self || $token instanceof AnOpeningStructure) {
                return false;
            }

            if (trim($token->text) !== '') {
                return true;
            }
        }

        return true;
    }

    /**
     * Appends a blank line and a line break to the tokens a rule builds,
     * where a blank line may come.
     *
     * @param AToken[] $tokens
     */
    public static function appendTo(array &$tokens) : void
    {
        if (self::mayFollow($tokens)) {
            $tokens[] = new self(self::SYNTHETIC, '');
            $tokens[] = new TLineBreak(self::SYNTHETIC, '');
        }
    }
}
