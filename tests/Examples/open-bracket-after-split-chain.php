<?php

yield $this->env
    ->getRuntime('Twig\Runtime\EscaperRuntimeForThisVeryLongExample')
    ->escape(
        CoreExtension::length(
            $this->environment->getCharset(),
            CoreExtension::getAttributeValue(
                $this->env,
                function () {
                    return 1;
                },
            ),
            "html",
        ),
    );
