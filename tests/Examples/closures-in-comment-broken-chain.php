<?php
$node->children()->beforeNormalization()
    // The content of the XML node is returned as the "value" key
    ->ifTrue(
        static function ($v) {
            return is_array($v) && isset($v['value']);
        },
    )->then(
        static function ($v) {
            return $v;
        },
    )->end()->fixXmlConfig('parameter');
