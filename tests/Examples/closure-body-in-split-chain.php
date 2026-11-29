<?php

$node->children()
    ->arrayNode('types')
    ->useAttributeAsKey('name')
    ->prototype('array')
    ->beforeNormalization()
    ->ifString()
    ->then(
        static function ($v) {
            return $v;
        },
    )
    ->end()
    ->children()
    ->scalarNode('class')
    ->isRequired()
    ->end()
    ->end()
    ->end()
    ->end()
    ->end();
