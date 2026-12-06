<?php

echo $context["helper"]
    ->profileSearchFilter(
        (
            isset($context["request"]) || array_key_exists("request", $context)
            ? $context["request"]
            : (
                function () {
                    throw new RuntimeError(
                        'Variable "request" does not exist.',
                        43,
                        $this->source,
                    );
                }
            )()
        ),
        $context["result"],
        "ip",
    );

echo $context["helper"]
    ->profileSearchFilter(
        (
            isset($context["requestFilters"])
                || array_key_exists("requestFilters", $context)
            ? $context["requestFilters"]
            : (
                function () {
                    throw new RuntimeError(
                        'Variable "requestFilters" does not exist.',
                        43,
                        $this->source,
                    );
                }
            )()
        ),
        $context["result"],
        "ip",
    );

echo $context["helper"]
    ->profileSearchFilter(
        isset($context["request"]) || array_key_exists("request", $context)
            ? $context["request"]
            : (
                function () {
                    throw new RuntimeError(
                        'Variable "request" does not exist.',
                        43,
                        $this->source,
                    );
                }
            )(),
    );
