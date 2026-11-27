<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpStyler\Source;

/**
 * Base for `and` and `or` parsed as `&&` and `||`, which keep the word
 * form where the symbol would group differently.
 */
abstract class ALogicalAsBoolean extends AToken
{
    private const LOOSER_THAN_BOOLEAN = [
        '=',
        '?',
        ':',
        T_AND_EQUAL,
        T_COALESCE,
        T_COALESCE_EQUAL,
        T_CONCAT_EQUAL,
        T_DIV_EQUAL,
        T_MINUS_EQUAL,
        T_MOD_EQUAL,
        T_MUL_EQUAL,
        T_OR_EQUAL,
        T_PLUS_EQUAL,
        T_POW_EQUAL,
        T_PRINT,
        T_SL_EQUAL,
        T_SR_EQUAL,
        T_THROW,
        T_XOR_EQUAL,
        T_YIELD,
        T_YIELD_FROM,
    ];

    /**
     * Whether the operator's expression holds one of $rivals, or an
     * operator that binds looser than the boolean form. With $andRivals,
     * an `and` there is a rival too where it keeps its word form, having
     * a rival of its own among those, since an `and` that becomes `&&`
     * still binds tighter than `||`.
     *
     * @param array<int|string> $rivals
     * @param ?array<int|string> $andRivals
     */
    protected static function hasRival(
        Parser $parser,
        array $rivals,
        ?array $andRivals = null,
    ) : bool
    {
        return self::hasRivalAt(
            $parser->source,
            $parser->source->offset(),
            $rivals,
            $andRivals,
        );
    }

    /**
     * @param array<int|string> $rivals
     * @param ?array<int|string> $andRivals
     */
    private static function hasRivalAt(
        Source $source,
        int $offset,
        array $rivals,
        ?array $andRivals,
    ) : bool
    {
        $rivals = [...self::LOOSER_THAN_BOOLEAN, ...$rivals];

        return self::scanRival($source, $rivals, $andRivals, $offset - 1, -1)
            || self::scanRival($source, $rivals, $andRivals, $offset + 1, 1);
    }

    /**
     * @param array<int|string> $rivals
     * @param ?array<int|string> $andRivals
     */
    private static function scanRival(
        Source $source,
        array $rivals,
        ?array $andRivals,
        int $i,
        int $step,
    ) : bool
    {
        $depth = 0;
        $count = $source->count();

        for (; $i >= 0 && $i < $count; $i += $step) {
            $token = $source->getAt($i);

            if ($token->is(T_ENCAPSED_AND_WHITESPACE)) {
                continue;
            }

            $depth += match ($token->text) {
                '(', '[', '{', '${', '#[' => $step,
                ')', ']', '}' => -$step,
                default => 0,
            };

            if ($depth < 0) {
                return false;
            }

            if ($depth > 0) {
                continue;
            }

            if ($step < 0 && $token->is(T_DOUBLE_ARROW)) {
                $rivals = [T_YIELD];
                continue;
            }

            if ($token->is([';', ',', T_DOUBLE_ARROW, T_CLOSE_TAG])) {
                return false;
            }

            if (
                $andRivals !== null
                && $token->is(T_LOGICAL_AND)
                && self::hasRivalAt($source, $i, $andRivals, null)
            ) {
                return true;
            }

            if ($token->is($rivals)) {
                return true;
            }
        }

        return false;
    }
}
