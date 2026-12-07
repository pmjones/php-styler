<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;

class TImplementsComma extends AToken
{
    public function splitAfter(Parser $parser) : ?TSplit
    {
        if ($parser->atNesting(TAnonymousClass::class)) {
            return null;
        }

        return new TSplitListComma(AToken::SYNTHETIC, '');
    }
}
