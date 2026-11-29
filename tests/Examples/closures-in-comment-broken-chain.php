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

$node->beforeNormalization()
    // Yaml normalization
    ->ifTrue(
        static function ($v) {
            return $v;
        },
    )
    ->then($normalizer)
    ->end()
    ->fixXmlConfig('entity', 'entities')
    ->children()
    ->arrayNode('entities')
    ->useAttributeAsKey('class')
    ->end();

$node->beforeNormalization()
    // Yaml normalization
    ->ifTrue(
        static function ($v) {
            return $v->foo(
                function () {
                    return 1;
                },
            )
                ->barrrrrrrrrrrrrrrrrrrrrrrrr()
                ->bazzzzzzzzzzzzzzzzzzzzzzzzzzzzzz()
                ->quxxxxxxxxxx();
        },
    )->then($normalizer);

$node->beforeNormalization()
    // Yaml normalization
    ->ifTrue(
        static function ($v) {
            return 1;
        },
    )
    ->then(
        (
            $vvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvv
            && $wwwwwwwwwwwwwwwwwwwwwwwwwwwwwwwwwwww
            && $xxxxxxxxxxxxxxxxx
        ),
    )
    ->end();
