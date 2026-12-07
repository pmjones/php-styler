<?php

$this->middlewareAggregate = new class (
    $middlewareHandlers,
) implements \IteratorAggregate {
    private \ArrayObject $cachedIterator;
};

$this->proxyClassNameResolver = new class extends AbstractResolver implements ProxyClassNameResolver {
    public function resolve() : string
    {
    }
};

$foo = someFunction(
    $argumentNumberOne,
    $argumentNumberTwo,
    new class implements FirstInterface, SecondInterface {
        public function run() : void
        {
        }
    },
);

$handler = new class (
    $serviceContainer,
    $eventDispatcher,
    $requestLogger,
) implements RequestHandlerInterface, LoggerAwareInterface {
    public function handle() : void
    {
    }
};

$listener = new class implements EventSubscriberInterface, LoggerAwareInterface, ResetInterface {
    public function reset() : void
    {
    }
};
