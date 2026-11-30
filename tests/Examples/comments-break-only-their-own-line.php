<?php

$x = foo([
    "a" => // line 16
        bar($b, $c),
    "b" => // line 17
        $d + $e,
    "c" => // line 18
        $f->g()->h(),
    "d" => // line 19
        $context["name"],
]);

$x = foo([
    'a' => bar($c, $d), // comment eight
    'b' => $e + $f, // comment nine
    'c' => 1,
]);

$x = $aaaa
    + // comment five
    $bbbb;

return // comment six
    $x;

$x = $aaaa // comment one
    + $bbbb;

$x = $aaaa->bbbb() // comment two
    ->cccc()
    ->dddd();

$x = $aaaa // comment three
    ? $bbbb
    : $cccc;

$x = foo(
    $aaaa, // comment four
    $bbbb,
    $cccc,
);

$x = foo([
    'a' => 1, // comment seven
    'b' => bar($c, $d),
]);

$f = function ($foo = null, $bar) : void // not OK
{
    echo 1;
};

foreach (array_unique($this->qb_cache_exists) as $val) // select, from, etc.
{
    echo $val;
}

if ($exp_time === Smarty::CLEAR_EXPIRED) {
    $where[] = 'expire < CURRENT_TIMESTAMP';
} // range test expiration time
elseif ($exp_time !== null) {
    $where[] = 'modified < NOW()';
}

foreach ($sideEffects as $sideEffect) {
    if (
        $sideEffect === SideEffect::STANDARD_OUTPUT
        || // stdout is fine, we will catch it
        $sideEffect === SideEffect::INPUT_OUTPUT // IO is fine
    ) {
        continue;
    }
}

function generateKey($config)
{
    return $config->version
        . ','
        . // possibly replace with function calls
        $config->getBatchSerial($this->type)
        . ','
        . $config->get($this->type . '.DefinitionRev');
}

$x = $aaaa
    ? $bbbb
    : $cccc
        && $dddd === false // comment one
        && (
            $eeee || $ffff // comment two
        );
