<?php

$isValid = (
    function () {
        return $this->hasRequiredFields()
            && $this->hasValidFormat()
            && $this->isWithinLimits();
    }
)();

echo $context["helper"]
    ->setHandler(
        attribute(
            $this->env,
            $this->source,
            (
                isset($context["collectorName"])
                    || array_key_exists("collectorName", $context)
                ? $context["collectorName"]
                : (
                    function () {
                        throw new RuntimeError(
                            'Variable "collectorName" does not exist.',
                            6,
                            $this->source,
                        );
                    }
                )()
            ),
            "controller",
            [],
        ),
    );

if (
    version_compare($phpVersion, '8.4', '>=')
    && ! $nightly
    && ($allJobs || ! $noJobs || $testBenchmarking)
    // push trigger is restricted to official repository
    && ($repository === 'php/php-src' || $trigger === 'pull_request')
) {
    $jobs['BENCHMARKING'] = true;
}

$context["prepend"] = ! (
    is_string(
        $compiled = (
            function () {
                return $this->compilePattern($context["money_pattern"]);
            }
        )(),
    )
    && is_string($opening = "{{")
    && str_starts_with($compiled, $opening)
    && ! str_ends_with($compiled, "}}")
);
