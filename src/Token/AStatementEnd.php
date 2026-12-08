<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

/**
 * A token that ends a statement. A semicolon parses it; a closing tag,
 * which ends the statement in place of a semicolon, only closes it.
 */
interface AStatementEnd
{
    /**
     * Closes the nesting the statement holds, printing nothing.
     */
    public static function close(Parser $parser, PhpToken $source) : void;
}
