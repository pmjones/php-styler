<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PHPUnit\Framework\TestCase;

class AStatementNestingTest extends TestCase
{
    private const ENDED_BY_SEMICOLON_IN_CONTEXT = [
        TConst::class,
        TReturnColon::class,
    ];

    private const NOT_ENDED_BY_CLOSING_TAG = [
        AnOpeningStructure::class,
        ATernaryNesting::class,
        AFnNesting::class,
        TFor::class,
        TForeach::class,
        TForOpeningParen::class,
    ];

    public function testClosingTagEndsWhatASemicolonEnds() : void
    {
        $missing = [];

        foreach (glob(dirname(__DIR__, 2) . '/src/Token/T*.php') ?: [] as $file) {
            $class = __NAMESPACE__ . '\\' . basename($file, '.php');

            if (! is_a($class, AToken::class, true)) {
                continue;
            }

            $endedBySemicolon = $class::END_SEMICOLON !== null
                || in_array($class, self::ENDED_BY_SEMICOLON_IN_CONTEXT, true);

            if (
                ! $endedBySemicolon || is_a($class, AStatementNesting::class, true)
            ) {
                continue;
            }

            foreach (self::NOT_ENDED_BY_CLOSING_TAG as $kind) {
                if (is_a($class, $kind, true)) {
                    continue 2;
                }
            }

            $missing[] = $class;
        }

        $this->assertSame([], $missing);
    }
}
