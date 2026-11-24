<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TDynamicMemberOpeningBrace extends AToken implements ADeferredGroupOpener
{
    /**
     * The split before the member operator this brace follows.
     */
    public ?TSplit $memberSplit = null;
}
