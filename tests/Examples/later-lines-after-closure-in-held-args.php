<?php

$this->setName('run-script')
    ->setDescription('Runs the scripts defined in composer.json')
    ->setDefinition([
        new InputArgument(
            'script',
            InputArgument::OPTIONAL,
            'Script name to run.',
            null,
            function () {
                return $this->getScripts();
            },
        ),
        new InputArgument(
            'args',
            InputArgument::IS_ARRAY | InputArgument::OPTIONAL,
            '',
        ),
        new InputOption('dev', null, InputOption::VALUE_NONE, 'Sets the dev mode.'),
    ])
    ->setHelp('foo');

$this->setName('run-script')
    ->setDescription('Runs the scripts defined in composer.json')
    ->setDefinition([
        new InputArgument(
            'script',
            InputArgument::OPTIONAL,
            'Script name to run.',
            null,
            function () {
                return $this->getScripts();
            },
        ),
    ])
    ->setHelp('Runs the scripts defined in composer.json.')
    ->setFoo('bar')
    ->setBaz('dib');
