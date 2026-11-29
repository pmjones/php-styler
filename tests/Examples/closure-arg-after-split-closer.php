<?php

$rootNode->children()
    ->scalarNode('organize_migrations')
    ->defaultValue(false)
    ->validate()
    ->ifTrue(
        function ($v) {
            return true;
        },
    )->thenInvalid('Invalid mode %s')->then(
        function ($v) {
            return constant('VERSIONS_ORGANIZATION_' . strtoupper($v));
        },
    )->end();
