<?php
function f(int|null &$a, false &$b, null &...$c)
{
}

$d = null & $e;
$f = $g | false & $h;
