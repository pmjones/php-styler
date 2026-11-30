<?php

$x = [
    "profiler_url" => // line 14
        (
            isset($context["profiler_url"])
                || array_key_exists("profiler_url", $context)
            ? $context["profiler_url"]
            : (
                function () {
                    throw new RuntimeError(
                        'Variable "profiler_url" does not exist.',
                        14,
                        $this->source,
                    );
                }
            )()
        ),
    "token" => (
        (
            // line 15
            $context["token"]
        ) ?? (
            isset($context["profile"]) ? $context["profile"] : (
                function () {
                    throw new RuntimeError(
                        'Variable "profile" does not exist.',
                        15,
                        $this->source,
                    );
                }
            )()
        )
    ),
    "name" => 1,
];

$x = [
    "profiler_url" => // line 14
        (
            isset($context["profiler_url"])
                || array_key_exists("profiler_url", $context)
            ? $context["profiler_url"]
            : (
                function () {
                    throw new RuntimeError(
                        'Variable "profiler_url" does not exist.',
                        14,
                        $this->source,
                    );
                }
            )()
        ),
    "token" => $a[0] . (
        (
            // line 15
            $context["token"]
        ) ?? (
            isset($context["profile"]) ? $context["profile"] : (
                function () {
                    throw new RuntimeError(
                        'Variable "profile" does not exist.',
                        15,
                        $this->source,
                    );
                }
            )()
        )
    ),
    "name" => 1,
];

$x = [
    "profiler_url" => // line 14
        (
            isset($context["profiler_url"])
                || array_key_exists("profiler_url", $context)
            ? $context["profiler_url"]
            : (
                function () {
                    throw new RuntimeError(
                        'Variable "profiler_url" does not exist.',
                        14,
                        $this->source,
                    );
                }
            )()
        ),
    "token" => function () {
        return $this->tokenStorage->getToken();
    },
    "name" => 1,
];
