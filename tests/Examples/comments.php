<?php

/**
 * Namespace docblock
 */
namespace Whatever;

/**
 * Function dockblock
 */
function foo()
{
}

/**
 * Class docblock
 */
class Whatever
{
    // const
    public const FOO = 'foo';

    /**
     * Property docblock
     */
    public string $foo;

    // property
    public string $bar;

    /**
     * Method docblock
     */
    public function foo()
    {
        // first comment in method
        $i ++;

        // comment later in method
        $i ++;
    }

    // method
    public function bar()
    {
        foo(
            $bar,

            /* comment makes expansive */
            $baz,
        );
    }

    public function baz(array $status)
    {
        return new Status(
            $status['runs'],

            /** @phpstan-ignore offsetAccess.notFound */
            $status['free_time'],
        );
    }

    /**
     * Comment in parameter
     */
    public function addHttpMethodHandler(
        $method,

        /* Callable */
        $handler,
    ) {
    }
}
