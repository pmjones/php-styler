<?php
declare(strict_types=1);

namespace PhpStyler\Rule\LineRule;

use PhpStyler\Line;
use PhpStyler\Token\AToken;
use PhpStyler\Token\TBlankLine;

/**
 * Puts a blank line between two statements when the Splitter broke either
 * one across lines.
 */
class InsertBlankLinesAroundSplits extends ALineRule
{
    /**
     * @param Line[] $lines
     * @return Line[]
     */
    public function apply(array $lines) : array
    {
        $seen = [];
        $split = [];

        foreach ($lines as $line) {
            $id = spl_object_id($line->source());

            if (isset($seen[$id])) {
                $split[$id] = true;
            }

            $seen[$id] = true;
        }

        for ($i = count($lines) - 1; $i > 0; $i --) {
            $above = $lines[$i - 1];
            $below = $lines[$i];

            if (! $this->shouldInsertBlankLine($above, $below, $split)) {
                continue;
            }

            array_splice(
                $lines,
                $i,
                0,
                [new Line([new TBlankLine(AToken::SYNTHETIC, "\n\n")])],
            );
        }

        return array_values($lines);
    }

    /**
     * @param array<int, true> $split ids of the source lines that were split
     */
    private function shouldInsertBlankLine(
        Line $above,
        Line $below,
        array $split,
    ) : bool
    {
        $last = $above->lastNonCommentToken();
        $first = $below->firstContentToken();
        $aboveId = spl_object_id($above->source());
        $belowId = spl_object_id($below->source());

        return $aboveId !== $belowId
            && (isset($split[$aboveId]) || isset($split[$belowId]))
            && ! $above->isBlank()
            && ! $below->isBlank()
            && $above->endsStatement()
            && $last?->style?->blankLineAfter !== false
            && $first?->style?->blankLineBefore !== false;
    }
}
