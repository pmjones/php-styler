<?php

$node->children()
    ->scalarNode('connectstring')
    ->end()
    ->end()
    ->beforeNormalization()
    ->ifTrue(
        static function ($v) {
            return ! isset($v['sessionMode']) && isset($v['session_mode']);
        },
    )->then(
        static function ($v) {
            $v['sessionMode'] = $v['session_mode'];

            return $v;
        },
    )->end();
