<?php
declare(strict_types=1);

namespace PhpStyler\Token;

/**
 * Marker for a closing paren, bracket, brace, or quote that ends an operand,
 * so that a `[` or `(` after it indexes or calls the operand, and a sign,
 * `++`, or `--` after it is binary or postfix.
 */
interface AnOperandEnd
{
}
