<?php
declare(strict_types=1);

namespace PhpStyler\Rule\LineRule;

use PhpStyler\Line;
use PhpStyler\Token\AClassBodyClosing;
use PhpStyler\Token\AClassBodyOpening;
use PhpStyler\Token\AMemberClosing;

abstract class AMemberNormalizer extends ALineRule
{
    /**
     * @param Line[] $lines
     * @return Line[]
     */
    public function apply(array $lines) : array
    {
        $regions = $this->findClassBodyRegions($lines);

        usort($regions, fn ($a, $b) => $b['openIndex'] <=> $a['openIndex']);

        $count = count($regions);

        for ($i = 0; $i < $count; $i ++) {
            $before = count($lines);
            $lines = $this->normalizeRegion($lines, $regions[$i]);
            $shift = count($lines) - $before;

            for ($j = $i + 1; $j < $count; $j ++) {
                if ($regions[$j]['closeIndex'] > $regions[$i]['closeIndex']) {
                    $regions[$j]['closeIndex'] += $shift;
                }
            }
        }

        return $lines;
    }

    /**
     * @param Line[] $lines
     * @return array<int, array{openIndex: int, closeIndex: int, memberIndent: int}>
     */
    protected function findClassBodyRegions(array $lines) : array
    {
        $stack = [];
        $regions = [];

        foreach ($lines as $i => $line) {
            $last = $line->lastContentToken();

            if ($last instanceof AClassBodyOpening) {
                $stack[] = ['openIndex' => $i, 'indent' => $line->indent];
            }

            $first = $line->firstContentToken();

            if ($first instanceof AClassBodyClosing && $stack !== []) {
                $opener = array_pop($stack);

                if ($opener['indent'] === $line->indent) {
                    $regions[] = [
                        'openIndex' => $opener['openIndex'],
                        'closeIndex' => $i,
                        'memberIndent' => $opener['indent'] + 1,
                    ];
                }
            }
        }

        return $regions;
    }

    /**
     * The indexes of the region's lines that hold its members' own code:
     * those at the member indent, and those deeper while a member's code
     * goes on there rather than in a body that the member opens.
     *
     * @param Line[] $lines
     * @param array{openIndex: int, closeIndex: int, memberIndent: int} $region
     * @return int[]
     */
    protected function memberLines(array $lines, array $region) : array
    {
        $result = [];
        $open = false;

        for ($i = $region['openIndex'] + 1; $i < $region['closeIndex']; $i ++) {
            $line = $lines[$i];

            if (
                $line->isBlank()
                || ($line->indent > $region['memberIndent'] && ! $open)
            ) {
                continue;
            }

            $result[] = $i;
            $last = $line->lastNonCommentToken();
            $open = ! $last instanceof AMemberClosing && $last?->text !== '{';
        }

        return $result;
    }

    /**
     * @param Line[] $lines
     * @param array{openIndex: int, closeIndex: int, memberIndent: int} $region
     * @return Line[]
     */
    abstract protected function normalizeRegion(
        array $lines,
        array $region,
    ) : array;
}
