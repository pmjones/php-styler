<?php

$parameters = array_map(
    fn (BetterReflectionParameter $parameter)
        => new class (
            $parameter,
            $this->initializerExprTypeResolver,
        ) implements ParameterReflection {
            public function getName() : string
            {
                return 1;
            }
        },
    $foo,
);
