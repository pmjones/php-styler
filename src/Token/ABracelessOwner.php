<?php
declare(strict_types=1);

namespace PhpStyler\Token;

/**
 * Marker for a control structure whose body may be a single statement
 * without braces; the parser adds the braces.
 */
interface ABracelessOwner
{
}
