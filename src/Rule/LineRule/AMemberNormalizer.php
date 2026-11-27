<?php
declare(strict_types=1);

namespace PhpStyler\Rule\LineRule;

use PhpStyler\Line;
use PhpStyler\Token\AClassBodyClosing;
use PhpStyler\Token\AClassBodyOpening;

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
     * @param Line[] $lines
     * @param array{openIndex: int, closeIndex: int, memberIndent: int} $region
     * @return Line[]
     */
    abstract protected function normalizeRegion(
        array $lines,
        array $region,
    ) : array;
}
