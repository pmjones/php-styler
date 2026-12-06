<?php

yield $this->env
    ->getRuntime('Twig\Runtime\EscaperRuntime')
    ->escape(
        CoreExtension::convertEncoding(
            (
                isset(
                    $context["textBodyForTheExampleMessageThatIsLongEnoughToSplitHereAsWell"],
                )
                    || array_key_exists("textBody", $context)
                ? $context["textBody"]
                : (
                    function () {
                        throw new RuntimeError(
                            'Variable "textBody" does not exist.',
                            417,
                            $this->source,
                        );
                    }
                )()
            ),
            "UTF-8",
        ),
        "html",
    );
