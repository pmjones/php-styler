<?php

class Template
{
    protected function doDisplay(array $context) : void
    {
        echo $this->env
            ->getRuntime('Symfony\Component\Form\FormRenderer')
            ->searchAndRenderBlock(
                'widget',
                [
                    "class" => (
                        attribute(
                            $this->env,
                            $this->source,
                            ($context["attr"] ?? null),
                            "class",
                            "any",
                        )
                        ? filter(
                            attribute(
                                $this->env,
                                $this->source,
                                ($context["attr"] ?? null),
                                "class",
                                "any",
                            ),
                            "",
                        )
                        : ""
                    ),
                    "domain" => (
                        $context["domain"] ?? (
                            function () {
                                throw new RuntimeError('No domain.');
                            }
                        )()
                    ),
                    "valid" => ($context["valid"] ?? null),
                ],
            );
    }
}
