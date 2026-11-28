<?php

$rootNode->children()
    ->scalarNode('organize_migrations')
    ->defaultValue(false)
    ->validate()
    ->ifTrue(
        function ($v) use ($organizeMigrationModes) {
            if (
                is_string($v) && in_array(strtoupper($v), $organizeMigrationModes, true)
            ) {
                return false;
            }

            return true;
        },
    )->thenInvalid('Invalid organize migrations mode value %s')->end();
