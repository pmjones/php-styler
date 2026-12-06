<?php

foo(
    match ($x) {
        1, 2, 4 => 'a',
        default => 'b',
    },
    $y,
);

$a = [
    'lastWeek' => static fn ($current) => match ($current->dayOfWeek) {
        1, 2, 4 => 'aaa',
        default => 'bbb',
    },
    'sameElse' => 'L',
];
