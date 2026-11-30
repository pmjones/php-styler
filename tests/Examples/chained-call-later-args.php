<?php

class Template
{
    protected function doDisplay(array $context) : void
    {
        if ($this->hasPattern()) {
            echo strtr(
                $pattern,
                [
                    "{{ year }}" => // line 43
                        $this->env
                            ->getRuntime(FormRenderer::class)
                            ->searchAndRenderBlock(
                                attribute(
                                    $this->env,
                                    $this->source,
                                    (
                                        $context["form"] ?? (
                                            function () {
                                                throw new RuntimeError('No form.');
                                            }
                                        )()
                                    ),
                                    "year",
                                    "any",
                                    false,
                                    false,
                                    false,
                                    43,
                                    "label",
                                    "attribute",
                                    "template",
                                ),
                            ),
                ],
            );
        }
    }
}
