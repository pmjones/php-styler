<?php

if (
    $aaaa || (
        // Everything else not in ucschar
        $character > 0xD7FF && $character < 0xF900
        || $character < 0xA0
        || $character > 0xEFFFD
    )
    && (
        // Everything not in iprivate, if it applies
        ! $iprivate || $character < 0xE000
    )
) {
    $x = 1;
}
