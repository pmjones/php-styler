<?php

$foo = $this->veryLongMethod()
    ?? $this->veryLongMethod()
    ?? $this->veryLongMethod()
    ?? $this->veryLongMethod()
    ?? $this->veryLongMethod();

// coalesce with ternary
function foo()
{
    $maxlifetime = (int) (
        ($this->ttl instanceof \Closure ? ($this->ttl)() : $this->ttl)
        ?? \ini_get('session.gc_maxlifetime')
    );
}

class foo
{
    public function get(string $value) : ?AcceptHeaderItem
    {
        return $this->items[$value]
            ?? $this->items[explode('/', $value)[0] . '/*']
            ?? $this->items['*/*']
            ?? $this->items['*']
            ?? null;
    }
}

// long arrow function after coalesce splits at the coalesce first
$handler = $options['veryLongHandlerName']
    ?? fn (VeryLongClassName $item) : string => $item->getVeryLongPropertyName();

// too-long arrow function after coalesce splits at the arrow too
$handler = $options['veryLongHandlerName']
    ?? fn (VeryLongClassName $item) : string
        => $item->getVeryLongPropertyName() . $item->getAnotherLongPropertyName();

// coalesce in an arrow function body stays with the arrow function
$handler = $options['veryLongHandlerName']
    ?? fn (VeryLongClassName $item) : string
        => $item->getVeryLongPropertyName() ?? $item->getDefault();

// static arrow function after coalesce splits at the coalesce first
$handler = $options['veryLongHandlerName']
    ?? static fn (VeryLongClassName $item) : string => $item->getName();
