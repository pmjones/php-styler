<?php
$foo = match ($bar) {
    'baz', 'dib' => 'zim',
    'dir', 'irk' => 'doom',
    default => 'foo',
};

$veryLongVariableName = match ($veryLongVariableName) {
    'veryLongElement',
    'veryLongElement',
    'veryLongElement',
    'veryLongElement' => 'veryLongElement',

    'veryLongElement',
    'veryLongElement',
    'veryLongElement',
    'veryLongElement' => 'veryLongElement',

    'veryLongElement',
    'veryLongElement',
    'veryLongElement',
    'veryLongElement' => 'veryLongElement',
};

// long arrow function in a match arm splits at its own arrow
$handler = match ($type) {
    'item' => fn (VeryLongClassName $item) : string
        => $item->getVeryLongPropertyName() . $item->getAnotherLongPropertyName(),

    default => null,
};
