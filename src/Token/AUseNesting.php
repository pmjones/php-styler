<?php
declare(strict_types=1);

namespace PhpStyler\Token;

/**
 * Marker for nesting pushed by an import statement (use, use function, use const).
 */
interface AUseNesting extends AStatementNesting
{
}
