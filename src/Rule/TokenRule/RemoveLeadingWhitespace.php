<?php
declare(strict_types=1);

namespace PhpStyler\Rule\TokenRule;

use PhpStyler\Token\AToken;
use PhpStyler\Token\TInlineHtml;
use PhpStyler\Token\TLineBreak;
use PhpStyler\Token\TPhpOpeningTag;
use PhpStyler\Token\TPhpOpeningTagContinuation;

class RemoveLeadingWhitespace extends ATokenRule
{
    /**
     * @param AToken[] $tokens
     * @return AToken[]
     */
    public function apply(array $tokens) : array
    {
        while ($tokens !== []) {
            $token = $tokens[0];

            if ($token instanceof TInlineHtml && trim($token->text) === '') {
                array_shift($tokens);
                continue;
            }

            break;
        }

        $first = $tokens[0] ?? null;

        if (
            $first instanceof TPhpOpeningTagContinuation
            && str_ends_with($first->text, "\n")
        ) {
            $tag = new TPhpOpeningTag($first->id, rtrim($first->text));
            $break = new TLineBreak(AToken::SYNTHETIC, '');
            array_splice($tokens, 0, 1, [$tag, $break]);
        }

        return $tokens;
    }
}
