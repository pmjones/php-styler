<?php

yield $this->env
    ->getRuntime('Symfony\Component\Form\FormRenderer')
    ->searchAndRenderBlock(
        CoreExtension::getAttribute(
            $this->env,
            $this->source,
            (
                isset($context["form"]) || array_key_exists("form", $context)
                ? $context["form"]
                : (
                    function () {
                        throw new RuntimeError(
                            'Variable "form" does not exist.',
                            63,
                            $this->source,
                        );
                    }
                )()
            ),
            "years",
            [],
            "any",
            false,
            false,
            false,
            63,
        ),
        'label',
    );
