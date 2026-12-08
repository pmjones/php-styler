<?php
declare(strict_types=1);

namespace PhpStyler\Token;

abstract class APhpClosingTag extends AToken
{
    /**
     * The end token of the statement this tag ends, which the tag stands in
     * for, as the statement's semicolon would have been parsed.
     */
    public ?AToken $statementEnd = null;
}
