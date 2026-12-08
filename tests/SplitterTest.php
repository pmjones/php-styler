<?php
declare(strict_types=1);

namespace PhpStyler;

use PhpStyler\Rule\LineRule\MergeParenBrace;
use PhpStyler\Rule\LineRule\RemoveTrailingBlankLines;
use PhpStyler\Rule\TokenRule\NormalizeTrailingCommas;
use PhpStyler\Styler;
use PhpStyler\TestFormat;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class SplitterTest extends TestCase
{
    /** @return array<string, array{0: string, 1: string}> */
    public static function provide44() : array
    {
        /** @php-styler-expansive */
        return [
            'trailing-comma-to-add-measured' => [
                <<<'CODE'
                <?php
                foo([$bbbbbbbbbbbbbbbbb, $ccccccccccccccccc]);
                CODE,
                <<<'EXPECT'
                <?php

                foo(
                    [
                        $bbbbbbbbbbbbbbbbb,
                        $ccccccccccccccccc,
                    ],
                );

                EXPECT,
            ],
            'trailing-comma-to-remove-not-measured' => [
                <<<'CODE'
                <?php
                foo(
                    $aaaaaaaaaa,
                    $bbbbbbbbbb,
                    $ccccccccccc,
                );
                CODE,
                <<<'EXPECT'
                <?php
                foo($aaaaaaaaaa, $bbbbbbbbbb, $ccccccccccc);

                EXPECT,
            ],
            'template-measured-from-last-closing-tag' => [
                <<<'CODE'
                <p>
                  <?php if ($c['b']) { ?>
                    <?php foo() ?>
                  <?php } ?>
                  <?php bar() ?>
                CODE,
                <<<'EXPECT'
                <p>
                  <?php if ($c['b']) { ?>
                    <?php foo() ?>
                  <?php } ?>
                  <?php bar() ?>

                EXPECT,
            ],
            'line-comment-before-closing-tag-not-split' => [
                <<<'CODE'
                <?php //c ?><p>aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa</p>
                CODE,
                <<<'EXPECT'
                <?php //c ?><p>aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa</p>
                EXPECT,
            ],
            'closer-follows-opener-on-continuation-line' => [
                <<<'CODE'
                <?php
                $x = $aaaaaaaaaaaaaaaa + $bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb + [1, 2, 3, 4];
                CODE,
                <<<'EXPECT'
                <?php

                $x = $aaaaaaaaaaaaaaaa
                    + $bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb
                    + [
                        1,
                        2,
                        3,
                        4,
                    ];

                EXPECT,
            ],
            'closer-stays-under-opener-around-own-line-comment' => [
                <<<'CODE'
                <?php
                function f()
                {
                    return new User(
                        /* ... */
                    );
                }
                CODE,
                <<<'EXPECT'
                <?php
                function f()
                {
                    return new User(
                        /* ... */
                    );
                }

                EXPECT,
            ],
            'commas-split-on-line-ending-in-comment' => [
                <<<'CODE'
                <?php
                $b = array_filter($c, function ($d) { // note
                    return $d;
                });
                CODE,
                <<<'EXPECT'
                <?php

                $b = array_filter(
                    $c,
                    function ($d) { // note
                        return $d;
                    },
                );

                EXPECT,
            ],
            'own-line-directive-keeps-next-line-whole' => [
                <<<'CODE'
                <?php
                // @phpstan-ignore booleanOr.alwaysTrue
                assert($alphaaaaaa || $bravoooooo || $charlie);
                CODE,
                <<<'EXPECT'
                <?php
                // @phpstan-ignore booleanOr.alwaysTrue
                assert($alphaaaaaa || $bravoooooo || $charlie);

                EXPECT,
            ],
            'trailing-directive-keeps-its-line-whole' => [
                <<<'CODE'
                <?php
                $result = foo($alphaaaa, $bravoooo); // @phpstan-ignore argument.type
                CODE,
                <<<'EXPECT'
                <?php
                $result = foo($alphaaaa, $bravoooo); // @phpstan-ignore argument.type

                EXPECT,
            ],
            'directive-keeps-its-line-whole-inside-split-statement' => [
                <<<'CODE'
                <?php
                $a = [
                    'x' => 1,
                    // @phpstan-ignore argument.type
                    'y' => foo($alphaaaaaaa, $bravoooooooo, $c),
                ];
                CODE,
                <<<'EXPECT'
                <?php

                $a = [
                    'x' => 1,
                    // @phpstan-ignore argument.type
                    'y' => foo($alphaaaaaaa, $bravoooooooo, $c),
                ];

                EXPECT,
            ],
            'directive-keeps-commas-of-its-line' => [
                <<<'CODE'
                <?php
                $a = foo(
                    $b, $c, // @phpstan-ignore argument.type
                    $d,
                );
                CODE,
                <<<'EXPECT'
                <?php

                $a = foo(
                    $b, $c, // @phpstan-ignore argument.type
                    $d,
                );

                EXPECT,
            ],
            'phpcs-ignore-keeps-line-whole' => [
                <<<'CODE'
                <?php
                // phpcs:ignore Generic.Foo
                $result = foo($alphaaaaa, $bravoooo, $charlie);
                $result = foo($alphaaaaa, $bravoooo); // phpcs:ignore
                CODE,
                <<<'EXPECT'
                <?php
                // phpcs:ignore Generic.Foo
                $result = foo($alphaaaaa, $bravoooo, $charlie);
                $result = foo($alphaaaaa, $bravoooo); // phpcs:ignore

                EXPECT,
            ],
            'code-coverage-ignore-keeps-only-its-own-line' => [
                <<<'CODE'
                <?php
                // @codeCoverageIgnore
                $result = foo($alphaaaaa, $bravoooo, $charlie);
                $result = foo($alphaaaa, $bravo); // @codeCoverageIgnore
                CODE,
                <<<'EXPECT'
                <?php
                // @codeCoverageIgnore
                $result = foo(
                    $alphaaaaa,
                    $bravoooo,
                    $charlie,
                );

                $result = foo($alphaaaa, $bravo); // @codeCoverageIgnore

                EXPECT,
            ],
            'pieces-under-a-directive-opener-indent' => [
                <<<'CODE'
                <?php
                // @phpstan-ignore x
                if (fooooooooooooo($alphaaaaaaa, $bravo)
                    // @phpstan-ignore y
                    || barrrrrrrrrrr($charlieeeeee, $delta)
                ) {
                    return;
                }
                if ($alphaaaaaaaaaaaa // @phpstan-ignore x
                    || $bravooooooooooooooooo) {
                    return;
                }
                CODE,
                <<<'EXPECT'
                <?php
                // @phpstan-ignore x
                if (fooooooooooooo($alphaaaaaaa, $bravo)
                    // @phpstan-ignore y
                    || barrrrrrrrrrr($charlieeeeee, $delta)
                ) {
                    return;
                }

                if ($alphaaaaaaaaaaaa // @phpstan-ignore x
                    || $bravooooooooooooooooo
                ) {
                    return;
                }

                EXPECT,
            ],
            'pieces-above-a-directive-closer-indent' => [
                <<<'CODE'
                <?php
                if ($alphaaaaaaaaaaaa
                    // @phpstan-ignore x
                    || $bravooooooooooooooooo || $charlie) {
                    return;
                }
                CODE,
                <<<'EXPECT'
                <?php
                if ($alphaaaaaaaaaaaa
                    // @phpstan-ignore x
                    || $bravooooooooooooooooo || $charlie) {
                    return;
                }

                EXPECT,
            ],
            'non-directive-docblock-does-not-keep-line-whole' => [
                <<<'CODE'
                <?php
                /** @var Foo $result */
                $result = foo($alphaaaaa, $bravoooo, $charlie);
                CODE,
                <<<'EXPECT'
                <?php

                /** @var Foo $result */
                $result = foo(
                    $alphaaaaa,
                    $bravoooo,
                    $charlie,
                );

                EXPECT,
            ],
            'dynamic-method-call-splits-with-its-chain' => [
                <<<'CODE'
                <?php
                $foo->getRenderer()->viewBuilder()->{'set' . ucfirst($method)}($config);
                CODE,
                <<<'EXPECT'
                <?php

                $foo->getRenderer()
                    ->viewBuilder()
                    ->{'set' . ucfirst($method)}($config);

                EXPECT,
            ],
            'first-class-callable-not-expanded' => [
                <<<'CODE'
                <?php
                $fooBar = $bar->bazDib ??= $bar->getService(...);
                CODE,
                <<<'EXPECT'
                <?php
                $fooBar = $bar->bazDib ??= $bar->getService(...);

                EXPECT,
            ],
            'short-line-unchanged' => [
                <<<'CODE'
                <?php
                echo foo($a, $b);
                CODE,
                <<<'EXPECT'
                <?php
                echo foo($a, $b);

                EXPECT,
            ],

            'comma-function-args' => [
                <<<'CODE'
                <?php
                someFunction($veryLongArgumentOne, $veryLongArgumentTwo, $veryLongArgumentThree);
                CODE,
                <<<'EXPECT'
                <?php

                someFunction(
                    $veryLongArgumentOne,
                    $veryLongArgumentTwo,
                    $veryLongArgumentThree,
                );

                EXPECT,
            ],

            'comma-array-literal' => [
                <<<'CODE'
                <?php
                $arr = [$veryLongValueOne, $veryLongValueTwo, $veryLongValueThree];
                CODE,
                <<<'EXPECT'
                <?php

                $arr = [
                    $veryLongValueOne,
                    $veryLongValueTwo,
                    $veryLongValueThree,
                ];

                EXPECT,
            ],

            'fluent-method-chain' => [
                <<<'CODE'
                <?php
                $result = $object->methodOne()->methodTwo()->methodThree();
                CODE,
                <<<'EXPECT'
                <?php

                $result = $object->methodOne()
                    ->methodTwo()
                    ->methodThree();

                EXPECT,
            ],

            'operator-boolean-operators' => [
                <<<'CODE'
                <?php
                $result = $conditionOne && $conditionTwo && $conditionThree;
                CODE,
                <<<'EXPECT'
                <?php

                $result = $conditionOne
                    && $conditionTwo
                    && $conditionThree;

                EXPECT,
            ],

            'operator-dot-concatenation' => [
                <<<'CODE'
                <?php
                $result = $longStringOne . $longStringTwo . $longStringThree;
                CODE,
                <<<'EXPECT'
                <?php

                $result = $longStringOne
                    . $longStringTwo
                    . $longStringThree;

                EXPECT,
            ],

            'comma-function-params' => [
                <<<'CODE'
                <?php
                function foo($longParamAlpha, $longParamBravo, $longParamCharlie) {}
                CODE,
                <<<'EXPECT'
                <?php

                function foo(
                    $longParamAlpha,
                    $longParamBravo,
                    $longParamCharlie,
                ) {
                }

                EXPECT,
            ],

            'comma-array-bracket' => [
                <<<'CODE'
                <?php
                $x = [$longValueAlpha, $longValueBravo, $longValueCharlie];
                CODE,
                <<<'EXPECT'
                <?php

                $x = [
                    $longValueAlpha,
                    $longValueBravo,
                    $longValueCharlie,
                ];

                EXPECT,
            ],

            'comma-trailing-comma' => [
                <<<'CODE'
                <?php
                someFunc($longArgAlpha, $longArgBravo, $longArgCharlie,);
                CODE,
                <<<'EXPECT'
                <?php

                someFunc(
                    $longArgAlpha,
                    $longArgBravo,
                    $longArgCharlie,
                );

                EXPECT,
            ],

            'comma-two-elements' => [
                <<<'CODE'
                <?php
                someFunc($veryLongArgumentAlpha, $veryLongArgumentBravo);
                CODE,
                <<<'EXPECT'
                <?php

                someFunc(
                    $veryLongArgumentAlpha,
                    $veryLongArgumentBravo,
                );

                EXPECT,
            ],

            'comma-use-variables' => [
                <<<'CODE'
                <?php
                $fn = function () use ($longVarAlpha, $longVarBravo, $longVarCharlie) {};
                CODE,
                <<<'EXPECT'
                <?php

                $fn = function () use (
                    $longVarAlpha,
                    $longVarBravo,
                    $longVarCharlie,
                ) {
                };

                EXPECT,
            ],

            'comma-attribute-args' => [
                <<<'CODE'
                <?php
                #[SomeAttribute($longArgAlpha, $longArgBravo, $longArgCharlie)]
                class Foo {}
                CODE,
                <<<'EXPECT'
                <?php

                #[SomeAttribute(
                    $longArgAlpha,
                    $longArgBravo,
                    $longArgCharlie,
                )]
                class Foo
                {
                }

                EXPECT,
            ],

            'comma-nested-array' => [
                <<<'CODE'
                <?php
                $x = [$a, [$longInnerAlpha, $longInnerBravo, $longInnerCharlie], $d];
                CODE,
                <<<'EXPECT'
                <?php

                $x = [
                    $a,
                    [
                        $longInnerAlpha,
                        $longInnerBravo,
                        $longInnerCharlie,
                    ],
                    $d,
                ];

                EXPECT,
            ],

            'fluent-nullsafe-chain' => [
                <<<'CODE'
                <?php
                $x = $obj?->alphaMethod()?->bravoMethod()?->charlieMethod();
                CODE,
                <<<'EXPECT'
                <?php

                $x = $obj?->alphaMethod()
                    ?->bravoMethod()
                    ?->charlieMethod();

                EXPECT,
            ],

            'fluent-mixed-chain' => [
                <<<'CODE'
                <?php
                $x = $object->alphaMethod()?->bravoMethod()->charlieMethod();
                CODE,
                <<<'EXPECT'
                <?php

                $x = $object->alphaMethod()
                    ?->bravoMethod()
                    ->charlieMethod();

                EXPECT,
            ],

            'operator-boolean-or' => [
                <<<'CODE'
                <?php
                $x = $longCondAlpha || $longCondBravo || $longCondCharlie;
                CODE,
                <<<'EXPECT'
                <?php

                $x = $longCondAlpha
                    || $longCondBravo
                    || $longCondCharlie;

                EXPECT,
            ],

            'operator-ternary' => [
                <<<'CODE'
                <?php
                $x = $someCondition ? $longValueAlpha : $longValueBravo;
                CODE,
                <<<'EXPECT'
                <?php

                $x = $someCondition
                    ? $longValueAlpha
                    : $longValueBravo;

                EXPECT,
            ],

            'operator-coalesce' => [
                <<<'CODE'
                <?php
                $x = $longValueAlpha ?? $longValueBravo ?? $longValueCharlie;
                CODE,
                <<<'EXPECT'
                <?php

                $x = $longValueAlpha
                    ?? $longValueBravo
                    ?? $longValueCharlie;

                EXPECT,
            ],

            'attribute-params' => [
                <<<'CODE'
                <?php
                function e(#[MyAttribute] int $alpha, #[MyAttribute] string $bravo) {}
                CODE,
                <<<'EXPECT'
                <?php

                function e(
                    #[MyAttribute]
                    int $alpha,
                    #[MyAttribute]
                    string $bravo,
                ) {
                }

                EXPECT,
            ],

            'operator-ternary-sole-arg' => [
                <<<'CODE'
                <?php
                foo($someCondition ? $longValueAlpha : $longValueBravo);
                CODE,
                <<<'EXPECT'
                <?php

                foo(
                    $someCondition
                        ? $longValueAlpha
                        : $longValueBravo,
                );

                EXPECT,
            ],

            'operator-coalesce-sole-element' => [
                <<<'CODE'
                <?php
                $x = [$longValueAlpha ?? $longValueBravo ?? $longValueCharlie];
                CODE,
                <<<'EXPECT'
                <?php

                $x = [
                    $longValueAlpha
                        ?? $longValueBravo
                        ?? $longValueCharlie,
                ];

                EXPECT,
            ],

            'comma-before-final-array-arg' => [
                <<<'CODE'
                <?php
                someLongFunctionName($alpha, $bravo, ['x', 'y']);
                CODE,
                <<<'EXPECT'
                <?php

                someLongFunctionName(
                    $alpha,
                    $bravo,
                    ['x', 'y'],
                );

                EXPECT,
            ],

            'comma-before-final-paren-arg' => [
                <<<'CODE'
                <?php
                someLongFunctionName($alpha, $bravo, ($x + $y));
                CODE,
                <<<'EXPECT'
                <?php

                someLongFunctionName(
                    $alpha,
                    $bravo,
                    ($x + $y),
                );

                EXPECT,
            ],

            'comma-new-args' => [
                <<<'CODE'
                <?php
                $x = new SomeClassName($longArgAlpha, $longArgBravo, $longArgCharlie);
                CODE,
                <<<'EXPECT'
                <?php

                $x = new SomeClassName(
                    $longArgAlpha,
                    $longArgBravo,
                    $longArgCharlie,
                );

                EXPECT,
            ],

            'comma-static-call' => [
                <<<'CODE'
                <?php
                SomeClass::staticMethod($longArgAlpha, $longArgBravo, $longArgCharlie);
                CODE,
                <<<'EXPECT'
                <?php

                SomeClass::staticMethod(
                    $longArgAlpha,
                    $longArgBravo,
                    $longArgCharlie,
                );

                EXPECT,
            ],

            'comma-nested-calls' => [
                <<<'CODE'
                <?php
                foo(bar($longArgAlpha), baz($longArgBravo), qux($longArgCharlie));
                CODE,
                <<<'EXPECT'
                <?php

                foo(
                    bar($longArgAlpha),
                    baz($longArgBravo),
                    qux($longArgCharlie),
                );

                EXPECT,
            ],

            'comma-array-arrows' => [
                <<<'CODE'
                <?php
                $x = ["alpha" => $longValAlpha, "bravo" => $longValBravo, "charlie" => $longValCharlie];
                CODE,
                <<<'EXPECT'
                <?php

                $x = [
                    "alpha" => $longValAlpha,
                    "bravo" => $longValBravo,
                    "charlie" => $longValCharlie,
                ];

                EXPECT,
            ],

            'paren-single-element' => [
                <<<'CODE'
                <?php
                foo($veryLongVariableNameThatIsTheSoleArgument);
                CODE,
                <<<'EXPECT'
                <?php

                foo(
                    $veryLongVariableNameThatIsTheSoleArgument,
                );

                EXPECT,
            ],

            'comma-method-call-args' => [
                <<<'CODE'
                <?php
                $obj->someMethod($longArgAlpha, $longArgBravo, $longArgCharlie);
                CODE,
                <<<'EXPECT'
                <?php

                $obj->someMethod(
                    $longArgAlpha,
                    $longArgBravo,
                    $longArgCharlie,
                );

                EXPECT,
            ],

            'comma-function-params-comment' => [
                <<<'CODE'
                <?php
                function foo($longParamAlpha, $longParamBravo, $longParamCharlie) // comment
                {
                }
                CODE,
                <<<'EXPECT'
                <?php

                function foo(
                    $longParamAlpha,
                    $longParamBravo,
                    $longParamCharlie,
                ) // comment
                {
                }

                EXPECT,
            ],

            'comma-typed-params' => [
                <<<'CODE'
                <?php
                function foo(string $longAlpha, int $longBravo, bool $longCharlie) : void {}
                CODE,
                <<<'EXPECT'
                <?php

                function foo(
                    string $longAlpha,
                    int $longBravo,
                    bool $longCharlie,
                ) : void
                {
                }

                EXPECT,
            ],

            'fluent-property-chain' => [
                <<<'CODE'
                <?php
                $x = $object->longPropertyAlpha->longPropertyBravo->longPropertyCharlie;
                CODE,
                <<<'EXPECT'
                <?php

                $x = $object->longPropertyAlpha
                    ->longPropertyBravo
                    ->longPropertyCharlie;

                EXPECT,
            ],

            'fluent-chain-with-args' => [
                <<<'CODE'
                <?php
                $x = $obj->alpha($a, $b)->bravo($c, $d)->charlie($e, $f);
                CODE,
                <<<'EXPECT'
                <?php

                $x = $obj->alpha($a, $b)
                    ->bravo($c, $d)
                    ->charlie($e, $f);

                EXPECT,
            ],

            // Two independent chains: $a->prop and $b->method()->chain()
            'fluent-two-independent-chains' => [
                <<<'CODE'
                <?php
                $a->longPropertyName = $b->longMethodAlpha()->longMethodBravo();
                CODE,
                <<<'EXPECT'
                <?php

                $a->longPropertyName = $b->longMethodAlpha()
                    ->longMethodBravo();

                EXPECT,
            ],

            // $this not orphaned from its method call
            'fluent-this-not-orphaned' => [
                <<<'CODE'
                <?php
                $closer->closesStaticMember = $this->hasPrevStaticBefore($closer->openingToken);
                CODE,
                <<<'EXPECT'
                <?php

                $closer->closesStaticMember = $this->hasPrevStaticBefore(
                    $closer->openingToken,
                );

                EXPECT,
            ],

            // Static property chain keeps ::$prop->method() splittable
            'fluent-static-property-chain' => [
                <<<'CODE'
                <?php
                $x = ClassName::$veryLongPropertyName->veryLongMethodAlpha()->veryLongMethodBravo();
                CODE,
                <<<'EXPECT'
                <?php

                $x = ClassName::$veryLongPropertyName
                    ->veryLongMethodAlpha()
                    ->veryLongMethodBravo();

                EXPECT,
            ],

            // Static method chain
            'fluent-static-method-chain' => [
                <<<'CODE'
                <?php
                $x = ClassName::veryLongStaticMethod()->veryLongMethodAlpha()->veryLongMethodBravo();
                CODE,
                <<<'EXPECT'
                <?php

                $x = ClassName::veryLongStaticMethod()
                    ->veryLongMethodAlpha()
                    ->veryLongMethodBravo();

                EXPECT,
            ],

            // Nullsafe chain not orphaned
            'fluent-nullsafe-not-orphaned' => [
                <<<'CODE'
                <?php
                $a->longPropertyName = $b?->longMethodAlpha()?->longMethodBravo();
                CODE,
                <<<'EXPECT'
                <?php

                $a->longPropertyName = $b?->longMethodAlpha()
                    ?->longMethodBravo();

                EXPECT,
            ],

            'fluent-call-head' => [
                <<<'CODE'
                <?php
                $result = makeSomething()->veryLongMethodName($alpha, $bravo);
                CODE,
                <<<'EXPECT'
                <?php

                $result = makeSomething()
                    ->veryLongMethodName($alpha, $bravo);

                EXPECT,
            ],

            'fluent-element-head' => [
                <<<'CODE'
                <?php
                $result = $items[0]->veryLongMethodName($alpha, $bravo);
                CODE,
                <<<'EXPECT'
                <?php

                $result = $items[0]
                    ->veryLongMethodName($alpha, $bravo);

                EXPECT,
            ],

            'fluent-new-head' => [
                <<<'CODE'
                <?php
                $stub = (new Generator())->testDouble($alpha, $bravo);
                CODE,
                <<<'EXPECT'
                <?php

                $stub = (new Generator())
                    ->testDouble($alpha, $bravo);

                EXPECT,
            ],

            'fluent-variable-head-after-other-chain' => [
                <<<'CODE'
                <?php
                $x = $y->z;
                $result = $items->veryLongMethodName($alpha, $bravo, $charlie);
                CODE,
                <<<'EXPECT'
                <?php
                $x = $y->z;

                $result = $items->veryLongMethodName(
                    $alpha,
                    $bravo,
                    $charlie,
                );

                EXPECT,
            ],

            'fluent-dynamic-member-chain' => [
                <<<'CODE'
                <?php
                $x = $object->{$name}->veryLongMethodAlpha()->veryLongMethodBravo();
                CODE,
                <<<'EXPECT'
                <?php

                $x = $object->{$name}
                    ->veryLongMethodAlpha()
                    ->veryLongMethodBravo();

                EXPECT,
            ],

            'operator-mixed-boolean' => [
                <<<'CODE'
                <?php
                $x = $condAlpha && $condBravo || $condCharlie && $condDelta;
                CODE,
                <<<'EXPECT'
                <?php

                $x = $condAlpha && $condBravo
                    || $condCharlie && $condDelta;

                EXPECT,
            ],

            'operator-dot-strings' => [
                <<<'CODE'
                <?php
                $x = "prefix_" . $longMiddlePart . "_suffix_extra_long";
                CODE,
                <<<'EXPECT'
                <?php

                $x = "prefix_"
                    . $longMiddlePart
                    . "_suffix_extra_long";

                EXPECT,
            ],

            'paren-bracket-access' => [
                <<<'CODE'
                <?php
                $x = $veryLongArrayName[$veryLongIndexVariableName];
                CODE,
                <<<'EXPECT'
                <?php
                $x = $veryLongArrayName[$veryLongIndexVariableName];

                EXPECT,
            ],

            'paren-bracket-access-splittable-key' => [
                <<<'CODE'
                <?php
                $x = $veryLongArrayName[$veryLongIndex + $offset];
                CODE,
                <<<'EXPECT'
                <?php

                $x = $veryLongArrayName[
                    $veryLongIndex + $offset
                ];

                EXPECT,
            ],

            // Condition context: operators split before fluent inside if()
            'condition-operator-over-fluent' => [
                <<<'CODE'
                <?php
                if ($obj->checkAlpha() && $obj->checkBravo() && $obj->checkCharlie()) {}
                CODE,
                <<<'EXPECT'
                <?php

                if (
                    $obj->checkAlpha()
                    && $obj->checkBravo()
                    && $obj->checkCharlie()
                ) {
                }

                EXPECT,
            ],

            'unsplittable-line' => [
                <<<'CODE'
                <?php
                $veryLongVariableNameThatCannotBeSplitAtAllBecauseItIsOneToken = 1;
                CODE,
                <<<'EXPECT'
                <?php
                $veryLongVariableNameThatCannotBeSplitAtAllBecauseItIsOneToken = 1;

                EXPECT,
            ],
            'adjacent-split-statements-separated' => [
                <<<'CODE'
                <?php
                $a = $bbbbbbbbbbbbbbbb . $cccccccccccccccc . $dddddddd;
                $e = $ffffffffffffffff . $gggggggggggggggg . $hhhhhhhh;
                CODE,
                <<<'EXPECT'
                <?php

                $a = $bbbbbbbbbbbbbbbb
                    . $cccccccccccccccc
                    . $dddddddd;

                $e = $ffffffffffffffff
                    . $gggggggggggggggg
                    . $hhhhhhhh;

                EXPECT,
            ],
            'in-string-method-call-leaves-earlier-splits' => [
                <<<'CODE'
                <?php
                $a = $bbbbbbbbbbbbbbbb . $cccccccccccccccc . $dddddddd;
                $e = "{$f->g()}";
                $h = $iiiiiiiiiiiiiiii . $jjjjjjjjjjjjjjjj . $kkkkkkkk;
                $l = "{$m->{$n}()}";
                CODE,
                <<<'EXPECT'
                <?php

                $a = $bbbbbbbbbbbbbbbb
                    . $cccccccccccccccc
                    . $dddddddd;

                $e = "{$f->g()}";

                $h = $iiiiiiiiiiiiiiii
                    . $jjjjjjjjjjjjjjjj
                    . $kkkkkkkk;

                $l = "{$m->{$n}()}";

                EXPECT,
            ],
            'own-line-comments-in-sibling-arrays' => [
                <<<'CODE'
                <?php
                $codes = [
                    'A' => [
                        // odd
                        'one' => 1,
                        'two' => 2,
                        'six' => 6,
                    ],
                    'B' => [
                        // even
                        'one' => 1,
                        'two' => 2,
                        'six' => 6,
                    ],
                    'C' => [
                        // right
                        'one' => 1,
                    ],
                ];
                CODE,
                <<<'EXPECT'
                <?php

                $codes = [
                    'A' => [
                        // odd
                        'one' => 1,
                        'two' => 2,
                        'six' => 6,
                    ],
                    'B' => [
                        // even
                        'one' => 1,
                        'two' => 2,
                        'six' => 6,
                    ],
                    'C' => [
                        // right
                        'one' => 1,
                    ],
                ];

                EXPECT,
            ],
            'statement-split-by-later-passes-separated' => [
                <<<'CODE'
                <?php
                $a = 1;
                foo([1, 2, function () {
                    return 1;
                }]);
                $b = 2;
                CODE,
                <<<'EXPECT'
                <?php
                $a = 1;

                foo(
                    [
                        1,
                        2,
                        function () {
                            return 1;
                        },
                    ],
                );

                $b = 2;

                EXPECT,
            ],
            'statement-ending-in-closure-separated-below' => [
                <<<'CODE'
                <?php
                $a = 1;
                $c = foo([$bbbbbbbbbbbbbbbb, $cccccccccccccccc, function () {
                    return 1;
                }]);
                $d = 2;
                CODE,
                <<<'EXPECT'
                <?php
                $a = 1;

                $c = foo(
                    [
                        $bbbbbbbbbbbbbbbb,
                        $cccccccccccccccc,
                        function () {
                            return 1;
                        },
                    ],
                );

                $d = 2;

                EXPECT,
            ],
            'no-blank-line-after-brace-with-comment' => [
                <<<'CODE'
                <?php
                $a = 1;
                $b = array_map(function ($d) { // note
                    return $d;
                });
                $e = 2;
                CODE,
                <<<'EXPECT'
                <?php
                $a = 1;

                $b = array_map(
                    function ($d) { // note
                        return $d;
                    },
                );

                $e = 2;

                EXPECT,
            ],
            'grouped-import-splits-at-commas' => [
                <<<'CODE'
                <?php
                use Foo\{Aaaaaaaaaaaaaa, Bbbbbbbbbbbbbbbb, Ccccccccccc};
                CODE,
                <<<'EXPECT'
                <?php

                use Foo\{
                    Aaaaaaaaaaaaaa,
                    Bbbbbbbbbbbbbbbb,
                    Ccccccccccc,
                };

                EXPECT,
            ],
            'function-group-splits-at-commas' => [
                <<<'CODE'
                <?php
                use function Foo\{aaaaaaaaaaaaaa, bbbbbbbbbbbbbbbb};
                CODE,
                <<<'EXPECT'
                <?php

                use function Foo\{
                    aaaaaaaaaaaaaa,
                    bbbbbbbbbbbbbbbb,
                };

                EXPECT,
            ],
            'const-group-splits-at-commas' => [
                <<<'CODE'
                <?php
                use const Foo\{AAAAAAAAAAAAAAAA, BBBBBBBBBBBBBBBBB};
                CODE,
                <<<'EXPECT'
                <?php

                use const Foo\{
                    AAAAAAAAAAAAAAAA,
                    BBBBBBBBBBBBBBBBB,
                };

                EXPECT,
            ],
            'mixed-group-splits-at-commas' => [
                <<<'CODE'
                <?php
                use Foo\{Aaaaaaaa, function bbbbbbbb, Cccccccc as D, const EEEEEEEE};
                CODE,
                <<<'EXPECT'
                <?php

                use Foo\{
                    Aaaaaaaa,
                    function bbbbbbbb,
                    Cccccccc as D,
                    const EEEEEEEE,
                };

                EXPECT,
            ],
            'unclosed-grouped-import-left-as-written' => [
                <<<'CODE'
                <?php
                use Foo\{Bar, Baz
                CODE,
                <<<'EXPECT'
                <?php
                use Foo\{Bar, Baz

                EXPECT,
            ],
            'short-grouped-import-joins' => [
                <<<'CODE'
                <?php
                use Foo\{
                    Bar,
                    Baz,
                };
                CODE,
                <<<'EXPECT'
                <?php
                use Foo\{Bar, Baz};

                EXPECT,
            ],
        ];
    }

    /** @return array<string, array{0: string, 1: string}> */
    public static function provide88() : array
    {
        /** @php-styler-expansive */
        return [
            'line-comment-before-semicolon-continues' => [
                <<<'CODE'
                <?php
                foo($a) // c
                ;
                CODE,
                <<<'EXPECT'
                <?php

                foo($a) // c
                    ;

                EXPECT,
            ],
            'line-comment-after-trailing-comma-list-continues' => [
                <<<'CODE'
                <?php
                foo($a, $b,) // c
                ;
                CODE,
                <<<'EXPECT'
                <?php

                foo($a, $b) // c
                    ;

                EXPECT,
            ],
            'line-comment-after-list-before-operator-continues' => [
                <<<'CODE'
                <?php
                $x = foo($a, $b) // c
                + $b;
                CODE,
                <<<'EXPECT'
                <?php

                $x = foo($a, $b) // c
                    + $b;

                EXPECT,
            ],
            'line-comment-after-chain-link-splits-the-chain' => [
                <<<'CODE'
                <?php
                $x = $doc->a(1)->item(0)-> // c
                    b(2)->item(0);
                CODE,
                <<<'EXPECT'
                <?php

                $x = $doc->a(1)
                    ->item(0)
                    ->// c
                    b(2)
                    ->item(0);

                EXPECT,
            ],
            'line-comment-after-operator-stays-level' => [
                <<<'CODE'
                <?php
                $x = $a + // c
                $b;
                CODE,
                <<<'EXPECT'
                <?php

                $x = $a
                    + // c
                    $b;

                EXPECT,
            ],
            'block-comment-before-semicolon-not-split' => [
                <<<'CODE'
                <?php
                foo($a) /* c */;
                CODE,
                <<<'EXPECT'
                <?php
                foo($a) /* c */;

                EXPECT,
            ],
            'block-comment-before-semicolon-after-array-not-split' => [
                <<<'CODE'
                <?php
                $x = [1, 2] /* c */;
                CODE,
                <<<'EXPECT'
                <?php
                $x = [1, 2] /* c */;

                EXPECT,
            ],
            'block-comments-before-semicolon-and-after-it-not-split' => [
                <<<'CODE'
                <?php
                foo($a) /* c */ /* d */; /* e */
                CODE,
                <<<'EXPECT'
                <?php
                foo($a) /* c */ /* d */; /* e */

                EXPECT,
            ],
            'docblock-before-semicolon-not-split' => [
                <<<'CODE'
                <?php
                return foo($a) /** c */;
                CODE,
                <<<'EXPECT'
                <?php
                return foo($a) /** c */;

                EXPECT,
            ],
            'block-comment-before-line-comment-before-semicolon-breaks' => [
                <<<'CODE'
                <?php
                foo($a) /* c */ // d
                ;
                CODE,
                <<<'EXPECT'
                <?php

                foo($a) /* c */ // d
                    ;

                EXPECT,
            ],
            'block-comment-mid-statement-breaks' => [
                <<<'CODE'
                <?php
                foo($a) /* c */ + 1;
                CODE,
                <<<'EXPECT'
                <?php

                foo($a) /* c */
                    + 1;

                EXPECT,
            ],
            'block-comment-before-for-clause-semicolon-forces' => [
                <<<'CODE'
                <?php
                for ($i = 0 /* c */; $i < 3; $i++) { }
                CODE,
                <<<'EXPECT'
                <?php

                for (
                    $i = 0 /* c */;
                    $i < 3;
                    $i ++
                ) {
                }

                EXPECT,
            ],
            'comma-over-fluent' => [
                <<<'CODE'
                <?php
                someLongFunctionName($firstObject->someLongMethodName(), $secondObject->anotherLongMethodName());
                CODE,
                <<<'EXPECT'
                <?php

                someLongFunctionName(
                    $firstObject->someLongMethodName(),
                    $secondObject->anotherLongMethodName(),
                );

                EXPECT,
            ],

            'dynamic-method-name-kept-whole' => [
                <<<'CODE'
                <?php
                $this->_tableMetadata[$rawName][$type] = $this->{'loadTable' . ucfirst($type)}($rawName);
                CODE,
                <<<'EXPECT'
                <?php

                $this->_tableMetadata[$rawName][$type] = $this->{'loadTable' . ucfirst($type)}(
                    $rawName,
                );

                EXPECT,
            ],

            'directive-in-string-not-expansive' => [
                <<<'CODE'
                <?php
                $a = '@php-styler-expansive';
                $b = [1, 2];
                $c = <<<TXT
                @php-styler-expansive
                TXT;
                $d = [3, 4];
                CODE,
                <<<'EXPECT'
                <?php
                $a = '@php-styler-expansive';
                $b = [1, 2];
                $c = <<<TXT
                @php-styler-expansive
                TXT;
                $d = [3, 4];

                EXPECT,
            ],

            'directive-not-first-on-comment-line-not-expansive' => [
                <<<'CODE'
                <?php
                // see @php-styler-expansive
                $b = [1, 2];
                /** Not @php-styler-expansive */
                $d = [3, 4];
                CODE,
                <<<'EXPECT'
                <?php
                // see @php-styler-expansive
                $b = [1, 2];

                /** Not @php-styler-expansive */
                $d = [3, 4];

                EXPECT,
            ],

            'directive-line-not-split-around-a-later-closer' => [
                <<<'CODE'
                <?php
                foo($b, [1, 2], function () { // @phpstan-ignore x
                    return 1;
                });
                CODE,
                <<<'EXPECT'
                <?php
                foo($b, [1, 2], function () { // @phpstan-ignore x
                    return 1;
                });

                EXPECT,
            ],

            'chained-call-bracket-indents-every-element' => [
                <<<'CODE'
                <?php
                $finder = Finder::create()
                    ->setParallelConfigWithAVeryLongName($alpha)
                    ->setRulesAndOtherThingsToo([
                        'alpha' => true,
                        'bravo' => true,
                        // comment
                    ]);
                CODE,
                <<<'EXPECT'
                <?php

                $finder = Finder::create()
                    ->setParallelConfigWithAVeryLongName($alpha)
                    ->setRulesAndOtherThingsToo(
                        [
                            'alpha' => true,
                            'bravo' => true,
                            // comment
                        ],
                    );

                EXPECT,
            ],
            'chained-call-bracket-indents-element-on-closer-line' => [
                <<<'CODE'
                <?php
                $finder = Finder::create()
                    ->setParallelConfigWithAVeryLongName($alpha)
                    ->setRulesAndOtherThingsToo(['alpha' => true,
                        // comment
                        'bravo' => true]);
                CODE,
                <<<'EXPECT'
                <?php

                $finder = Finder::create()
                    ->setParallelConfigWithAVeryLongName($alpha)
                    ->setRulesAndOtherThingsToo(
                        [
                            'alpha' => true,
                            // comment
                            'bravo' => true,
                        ],
                    );

                EXPECT,
            ],
            'own-line-comment-keeps-continuation-indent' => [
                <<<'CODE'
                <?php
                $x = $a
                    // c
                    + $b;
                CODE,
                <<<'EXPECT'
                <?php
                $x = $a
                    // c
                    + $b;

                EXPECT,
            ],
            'own-line-comments-each-keep-continuation-indent' => [
                <<<'CODE'
                <?php
                $x = $a
                    // c
                    + $b
                    // d
                    + $c;
                CODE,
                <<<'EXPECT'
                <?php
                $x = $a
                    // c
                    + $b
                    // d
                    + $c;

                EXPECT,
            ],
            'blank-line-after-own-line-comment-keeps-continuation-indent' => [
                <<<'CODE'
                <?php
                $x = $a
                    // c

                    + $b;
                CODE,
                <<<'EXPECT'
                <?php
                $x = $a
                    // c

                    + $b;

                EXPECT,
            ],
            'own-line-comment-continuation-lines-up-inside-brackets' => [
                <<<'CODE'
                <?php
                foo(
                    $a
                    // c
                    + $b,
                );
                CODE,
                <<<'EXPECT'
                <?php

                foo(
                    $a
                    // c
                    + $b,
                );

                EXPECT,
            ],
            'own-line-comment-continuation-indents-from-its-statement' => [
                <<<'CODE'
                <?php
                class A
                {
                    public function f()
                    {
                        return $a
                            // c
                            . $b;
                    }
                }
                CODE,
                <<<'EXPECT'
                <?php
                class A
                {
                    public function f()
                    {
                        return $a
                            // c
                            . $b;
                    }
                }

                EXPECT,
            ],
            'operator-ending-line-keeps-continuation-indent-after-comment' => [
                <<<'CODE'
                <?php
                $x = $cond ?
                    // c
                    $b : $c;
                CODE,
                <<<'EXPECT'
                <?php
                $x = $cond ?
                    // c
                    $b : $c;

                EXPECT,
            ],
            'operator-before-trailing-comment-keeps-continuation-indent' => [
                <<<'CODE'
                <?php
                $x = $cond ? // t
                    // c
                    $b : $c;
                CODE,
                <<<'EXPECT'
                <?php
                $x = $cond ? // t
                    // c
                    $b : $c;

                EXPECT,
            ],
            'split-continuation-line-keeps-its-pieces-level' => [
                <<<'CODE'
                <?php
                $x = $alpha
                    // c
                    && $bravooooooooooooooo === false && $charlieeeeeeeeeeeeeeeeee === false && $deltaaaaaaaaa;
                CODE,
                <<<'EXPECT'
                <?php
                $x = $alpha
                    // c
                    && $bravooooooooooooooo === false
                    && $charlieeeeeeeeeeeeeeeeee === false
                    && $deltaaaaaaaaa;

                EXPECT,
            ],
            'own-line-comment-continuation-indents-in-closure-inside-brackets' => [
                <<<'CODE'
                <?php
                foo(function () {
                    return $a
                        // c
                        . $b;
                });
                CODE,
                <<<'EXPECT'
                <?php

                foo(
                    function () {
                        return $a
                            // c
                            . $b;
                    },
                );

                EXPECT,
            ],
            'closed-bracket-leaves-later-continuation-indent' => [
                <<<'CODE'
                <?php
                foo(
                    // c
                    $a,
                );
                $x = $a
                    // d
                    + $b;
                CODE,
                <<<'EXPECT'
                <?php
                foo(
                    // c
                    $a,
                );

                $x = $a
                    // d
                    + $b;

                EXPECT,
            ],
            'chain-split-late-in-expanded-element-indents-its-links' => [
                <<<'CODE'
                <?php
                class A
                {
                    public function f()
                    {
                        return [
                            'key' => [
                                new Exception(
                                    Message::new('notmulti', [], 'badvalue')->plaintextParams('foobarb'),
                                ),
                            ],

                        ];
                    }
                }
                CODE,
                <<<'EXPECT'
                <?php
                class A
                {
                    public function f()
                    {
                        return [
                            'key' => [
                                new Exception(
                                    Message::new('notmulti', [], 'badvalue')
                                        ->plaintextParams('foobarb'),
                                ),
                            ],

                        ];
                    }
                }

                EXPECT,
            ],
            'chain-continuation-line-keeps-its-links-level' => [
                <<<'CODE'
                <?php
                $x = $foo
                    // c
                    ->alphaaaaaaaaaaa($one)->bravoooooooooooo($two)->charlieeeeeeeeee($three)->deltaaaaaa();
                CODE,
                <<<'EXPECT'
                <?php
                $x = $foo
                    // c
                    ->alphaaaaaaaaaaa($one)
                    ->bravoooooooooooo($two)
                    ->charlieeeeeeeeee($three)
                    ->deltaaaaaa();

                EXPECT,
            ],
            'blank-line-inside-split-bracket-keeps-elements-in-line' => [
                <<<'CODE'
                <?php
                $capabilities = [

                    'block/blog_menu:addinstance' => [
                        'riskbitmask' => RISK_SPAM | RISK_XSS,

                        'captype' => 'write',
                        'contextlevel' => CONTEXT_BLOCK,
                    ],
                ];
                CODE,
                <<<'EXPECT'
                <?php
                $capabilities = [

                    'block/blog_menu:addinstance' => [
                        'riskbitmask' => RISK_SPAM | RISK_XSS,

                        'captype' => 'write',
                        'contextlevel' => CONTEXT_BLOCK,
                    ],
                ];

                EXPECT,
            ],
            'own-line-comment-in-condition-lines-up-pieces-before-it' => [
                <<<'CODE'
                <?php
                if (
                    stripos($package, "alpha") !== false && stripos($package, "bravo") === false && stripos($package, "charlie") === false
                    // comment
                    && stripos($package, "delta") === false
                ) {
                    echo 1;
                }
                CODE,
                <<<'EXPECT'
                <?php

                if (
                    stripos($package, "alpha") !== false
                    && stripos($package, "bravo") === false
                    && stripos($package, "charlie") === false
                    // comment
                    && stripos($package, "delta") === false
                ) {
                    echo 1;
                }

                EXPECT,
            ],
            'own-line-comment-in-condition-lines-up-pieces-after-it' => [
                <<<'CODE'
                <?php
                if (
                    $delta
                    // comment
                    && stripos($package, "alpha") !== false && stripos($package, "bravo") === false && stripos($package, "charlie") === false
                ) {
                    echo 1;
                }
                CODE,
                <<<'EXPECT'
                <?php

                if (
                    $delta
                    // comment
                    && stripos($package, "alpha") !== false
                    && stripos($package, "bravo") === false
                    && stripos($package, "charlie") === false
                ) {
                    echo 1;
                }

                EXPECT,
            ],
            'own-line-comment-in-condition-indents-tighter-pieces-after-it' => [
                <<<'CODE'
                <?php
                if (
                    $alpha
                    // comment
                    && $bravo * $charlie * $delta * $echo * $foxtrot * $golf * $hotel * $india * $juliet * $kilo
                ) {
                    echo 1;
                }
                CODE,
                <<<'EXPECT'
                <?php

                if (
                    $alpha
                    // comment
                    && $bravo
                        * $charlie
                        * $delta
                        * $echo
                        * $foxtrot
                        * $golf
                        * $hotel
                        * $india
                        * $juliet
                        * $kilo
                ) {
                    echo 1;
                }

                EXPECT,
            ],
            'own-line-comment-in-condition-keeps-paren-indent-of-tighter-split' => [
                <<<'CODE'
                <?php
                if (
                    is_array($alpha)
                    // comment
                    && preg_match('/^%(?P<argnum>[0-9]*\$)?(?P<width>[0-9]*)\.?[0-9]*(?P<specifier>[sbdeEfFgGhHouxX])$/', $bravo) === 1
                ) {
                    echo 1;
                }
                CODE,
                <<<'EXPECT'
                <?php

                if (
                    is_array($alpha)
                    // comment
                    && preg_match(
                            '/^%(?P<argnum>[0-9]*\$)?(?P<width>[0-9]*)\.?[0-9]*(?P<specifier>[sbdeEfFgGhHouxX])$/',
                            $bravo,
                        )
                        === 1
                ) {
                    echo 1;
                }

                EXPECT,
            ],
            'own-line-comment-after-chain-split-indents-later-args' => [
                <<<'CODE'
                <?php
                $db->expects($this->once())->method('selectRow')->with($this->equalTo(['revision', 'page', 'temp_rev_comment' => 'revision_comment_temp', 'user']),
                    // comment
                    $this->isType('array'),
                )->willReturn($row);
                CODE,
                <<<'EXPECT'
                <?php

                $db->expects($this->once())
                    ->method('selectRow')
                    ->with(
                        $this->equalTo(
                            ['revision', 'page', 'temp_rev_comment' => 'revision_comment_temp', 'user'],
                        ),
                        // comment
                        $this->isType('array'),
                    )->willReturn($row);

                EXPECT,
            ],
            'closure-body-in-nested-args-indents-continuations' => [
                <<<'CODE'
                <?php
                $lazy = new IncludeFile(new Call(function ($container) {
                    return dirname(__DIR__) . DIRECTORY_SEPARATOR . 'include_file_named_long.php';
                }));
                CODE,
                <<<'EXPECT'
                <?php

                $lazy = new IncludeFile(
                    new Call(
                        function ($container) {
                            return dirname(__DIR__)
                                . DIRECTORY_SEPARATOR
                                . 'include_file_named_long.php';
                        },
                    ),
                );

                EXPECT,
            ],
            'element-between-own-line-comments-indents-continuations' => [
                <<<'CODE'
                <?php
                foo(
                    // comment
                    stripos($package, "alpha") !== false && stripos($package, "bravo") === false && stripos($package, "charlie") === false,
                    // comment
                    $delta,
                );
                CODE,
                <<<'EXPECT'
                <?php
                foo(
                    // comment
                    stripos($package, "alpha") !== false
                        && stripos($package, "bravo") === false
                        && stripos($package, "charlie") === false,
                    // comment
                    $delta,
                );

                EXPECT,
            ],
            'line-after-split-bracket-closer-measures-at-its-own-indent' => [
                <<<'CODE'
                <?php
                $x = [
                    [
                        'name',
                        [
                            ['a', 'b'],

                            ['c', 'd'],
                        ],
                    ],
                    [
                        'extra patterns overwrite patterns',
                        ['controller' => 'post', 'extraPatterns' => ['POST' => 'new', 'GET' => 'old']],
                    ],
                ];
                CODE,
                <<<'EXPECT'
                <?php

                $x = [
                    [
                        'name',
                        [
                            ['a', 'b'],

                            ['c', 'd'],
                        ],
                    ],
                    [
                        'extra patterns overwrite patterns',
                        ['controller' => 'post', 'extraPatterns' => ['POST' => 'new', 'GET' => 'old']],
                    ],
                ];

                EXPECT,
            ],
            'directive-keeps-condition-opener-on-its-line' => [
                <<<'CODE'
                <?php
                if ($alpha && $bravo) { // @phpstan-ignore-line
                    echo 1;
                }
                if ($alpha && $bravo // @phpstan-ignore-line
                    // comment
                    && $charlie
                ) {
                    echo 1;
                }
                CODE,
                <<<'EXPECT'
                <?php
                if ($alpha && $bravo) { // @phpstan-ignore-line
                    echo 1;
                }

                if ($alpha && $bravo // @phpstan-ignore-line
                    // comment
                    && $charlie
                ) {
                    echo 1;
                }

                EXPECT,
            ],
            'directive-keeps-condition-closer-on-its-line' => [
                <<<'CODE'
                <?php
                if ($alpha
                    // comment
                    && $bravo) { // @phpstan-ignore-line
                    echo 1;
                }
                CODE,
                <<<'EXPECT'
                <?php
                if ($alpha
                    // comment
                    && $bravo) { // @phpstan-ignore-line
                    echo 1;
                }

                EXPECT,
            ],
            'match-arm-trailing-comma-before-long-body' => [
                <<<'CODE'
                <?php
                match ($name) {
                    'alpha', 'bravo', => $context[$name] = filter_var($charlieeeeeeeeeeeeeeeeeeeeeeeeee, \FILTER_VALIDATE_BOOLEAN),
                    default => null,
                };
                CODE,
                <<<'EXPECT'
                <?php
                match ($name) {
                    'alpha',
                    'bravo',
                    => $context[$name] = filter_var(
                        $charlieeeeeeeeeeeeeeeeeeeeeeeeee,
                        \FILTER_VALIDATE_BOOLEAN,
                    ),
                    default => null,
                };

                EXPECT,
            ],
            'directive-after-opener-stays-on-its-line' => [
                <<<'CODE'
                <?php
                if ($alpha && in_array($bravo, [ // @phpstan-ignore-line
                    'x',
                ], true)) {
                    echo 1;
                }
                $x = foo( # @phpstan-ignore-line
                    $bravo,
                );
                $y = [
                    // @phpstan-ignore-line
                    1,
                ];
                CODE,
                <<<'EXPECT'
                <?php

                if ($alpha && in_array($bravo, [ // @phpstan-ignore-line
                    'x',
                ], true)) {
                    echo 1;
                }

                $x = foo( # @phpstan-ignore-line
                    $bravo,
                );

                $y = [
                    // @phpstan-ignore-line
                    1,
                ];

                EXPECT,
            ],
            'own-line-comment-in-bracket-of-moved-line-moves-with-it' => [
                <<<'CODE'
                <?php
                $x = $alpha &&
                    // c
                    $bravo + $charlie + $delta + $echo + $foxtrot + $golf + $hotel + $india + $juliet + foo($a,
                    // d
                    $b) + $kilo + $lima + $mike + $november + $oscar + $papa + $quebec + $romeo + $sierra;
                CODE,
                <<<'EXPECT'
                <?php
                $x = $alpha &&
                    // c
                    $bravo
                    + $charlie
                    + $delta
                    + $echo
                    + $foxtrot
                    + $golf
                    + $hotel
                    + $india
                    + $juliet
                    + foo(
                        $a,
                        // d
                        $b,
                    ) + $kilo + $lima + $mike + $november + $oscar + $papa + $quebec + $romeo + $sierra;

                EXPECT,
            ],
            'line-after-closer-of-moved-line-bracket-lines-up-its-pieces' => [
                <<<'CODE'
                <?php
                $x = $alpha &&
                    // c
                    $bravo + foo($a,
                    // d
                    $b) + $kilo + $lima + $mike + $november + $oscar + $papa + $quebec + $romeo + $sierra + $tango;
                CODE,
                <<<'EXPECT'
                <?php
                $x = $alpha &&
                    // c
                    $bravo + foo(
                        $a,
                        // d
                        $b,
                    )
                    + $kilo
                    + $lima
                    + $mike
                    + $november
                    + $oscar
                    + $papa
                    + $quebec
                    + $romeo
                    + $sierra
                    + $tango;

                EXPECT,
            ],
            'closure-body-of-moved-line-moves-with-it' => [
                <<<'CODE'
                <?php
                $x = $foo
                    // c
                    ->alpha()->bravo(function () {
                        return 1;
                    });
                CODE,
                <<<'EXPECT'
                <?php
                $x = $foo
                    // c
                    ->alpha()->bravo(
                        function () {
                            return 1;
                        },
                    );

                EXPECT,
            ],
            'blank-line-before-closer-line-after-chain-split-indents-it' => [
                <<<'CODE'
                <?php
                $this->assertSameeeeeeeeeeeeee($expected)->withMessageeeeeeeeeee($message)->andAlsoooooo($alpha, $bravo,

                    $delta);
                CODE,
                <<<'EXPECT'
                <?php

                $this->assertSameeeeeeeeeeeeee($expected)
                    ->withMessageeeeeeeeeee($message)
                    ->andAlsoooooo(
                        $alpha,
                        $bravo,

                        $delta,
                    );

                EXPECT,
            ],
            'blank-line-after-chain-split-opener-keeps-elements-in-line' => [
                <<<'CODE'
                <?php
                $x = [
                    $this->assertSameeeeeeeeeeeeee($expected)->withMessageeeeeeeeeee($message)->andAlsoooooo($alpha,

                    $delta),
                ];
                CODE,
                <<<'EXPECT'
                <?php

                $x = [
                    $this->assertSameeeeeeeeeeeeee($expected)
                        ->withMessageeeeeeeeeee($message)
                        ->andAlsoooooo(
                            $alpha,

                            $delta,
                        ),
                ];

                EXPECT,
            ],
            'own-line-comments-in-nested-brackets-of-moved-line-move-with-it' => [
                <<<'CODE'
                <?php
                $x = $alpha &&
                    // c
                    foo($a, bar($b,
                    // d
                    $c), $e,
                    // f
                    $g);
                CODE,
                <<<'EXPECT'
                <?php
                $x = $alpha &&
                    // c
                    foo(
                        $a,
                        bar(
                            $b,
                            // d
                            $c,
                        ),
                        $e,
                        // f
                        $g,
                    );

                EXPECT,
            ],
            'continuation-of-sibling-piece-after-chain-split-indents-from-it' => [
                <<<'CODE'
                <?php
                $actual = $this->atlas->select(StudentMapper::CLASS)->where('student_fn < ?', 'D')->with(['degree', 'enrollments' => $alphaaaaaaa . $bravoooooooo . $charlieeeeeee . $deltaaaaaaa . $echoooooo . $foxtrottttt,
                    // c
                    'courses',
                ])->fetchRecordSet();
                CODE,
                <<<'EXPECT'
                <?php

                $actual = $this->atlas
                    ->select(StudentMapper::CLASS)
                    ->where('student_fn < ?', 'D')
                    ->with(
                        [
                            'degree',
                            'enrollments' => $alphaaaaaaa
                                . $bravoooooooo
                                . $charlieeeeeee
                                . $deltaaaaaaa
                                . $echoooooo
                                . $foxtrottttt,
                            // c
                            'courses',
                        ],
                    )->fetchRecordSet();

                EXPECT,
            ],
            'own-line-comment-after-assignment-indents-value' => [
                <<<'CODE'
                <?php
                $x =
                // c
                $y;
                CODE,
                <<<'EXPECT'
                <?php
                $x =
                    // c
                    $y;

                EXPECT,
            ],
            'own-line-comment-after-compound-assignment-indents-value' => [
                <<<'CODE'
                <?php
                $x .=
                // c
                'alpha' . 'bravo';
                CODE,
                <<<'EXPECT'
                <?php
                $x .=
                    // c
                    'alpha' . 'bravo';

                EXPECT,
            ],
            'own-line-comment-after-member-assignment-indents-value' => [
                <<<'CODE'
                <?php
                class A
                {
                    public $p =
                    // c
                    [1, 2];

                    const Q =
                    // c
                    1;
                }
                CODE,
                <<<'EXPECT'
                <?php
                class A
                {
                    public $p =
                        // c
                        [1, 2];

                    const Q =
                        // c
                        1;
                }

                EXPECT,
            ],
            'closure-after-assignment-moves-with-its-line' => [
                <<<'CODE'
                <?php
                $x =
                // c
                function ($a) {
                    return $a;
                };
                CODE,
                <<<'EXPECT'
                <?php
                $x =
                    // c
                    function ($a) {
                        return $a;
                    };

                EXPECT,
            ],
            'brace-before-trailing-directive-stays-on-its-line' => [
                <<<'CODE'
                <?php
                function foo() : ?string { // @phpstan-ignore return.unusedType
                    return 'a';
                }
                CODE,
                <<<'EXPECT'
                <?php
                function foo() : ?string { // @phpstan-ignore return.unusedType
                    return 'a';
                }

                EXPECT,
            ],

            'line-over-limit-after-later-indent-split-again' => [
                <<<'CODE'
                <?php
                $x = [
                    'k' => [
                        ['fromrev' => 'xxxxxxxxxxxxxx', 'torelative' => 'current', 'prop' => 'identifiers'],
                        2,
                    ],
                    // comment
                    'b' => 1,
                ];
                CODE,
                <<<'EXPECT'
                <?php

                $x = [
                    'k' => [
                        [
                            'fromrev' => 'xxxxxxxxxxxxxx',
                            'torelative' => 'current',
                            'prop' => 'identifiers',
                        ],
                        2,
                    ],
                    // comment
                    'b' => 1,
                ];

                EXPECT,
            ],

            'lines-inside-bracket-follow-closer-split' => [
                <<<'CODE'
                <?php
                $codes = [
                    'A' => [
                        // c1
                        '0' => '1',
                    ],
                    'B' => [
                        // c2
                        '0' => '2',
                    ],
                ];
                CODE,
                <<<'EXPECT'
                <?php

                $codes = [
                    'A' => [
                        // c1
                        '0' => '1',
                    ],
                    'B' => [
                        // c2
                        '0' => '2',
                    ],
                ];

                EXPECT,
            ],

            'reentrant-split' => [
                <<<'CODE'
                <?php
                foo($conditionAlpha && $conditionBravo && $conditionCharlie, $conditionDelta && $conditionEcho && $conditionFoxtrot);
                CODE,
                <<<'EXPECT'
                <?php

                foo(
                    $conditionAlpha && $conditionBravo && $conditionCharlie,
                    $conditionDelta && $conditionEcho && $conditionFoxtrot,
                );

                EXPECT,
            ],

            'comma-typed-params-defaults' => [
                <<<'CODE'
                <?php
                function processUserData(string $firstName, string $lastName, int $age = 0, bool $isActive = true) : void {}
                CODE,
                <<<'EXPECT'
                <?php

                function processUserData(
                    string $firstName,
                    string $lastName,
                    int $age = 0,
                    bool $isActive = true,
                ) : void
                {
                }

                EXPECT,
            ],

            'comma-constructor-promotion' => [
                <<<'CODE'
                <?php
                class Foo { public function __construct(private readonly string $firstName, private readonly string $lastName) {} }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public function __construct(
                        private readonly string $firstName,
                        private readonly string $lastName,
                    ) {
                    }
                }

                EXPECT,
            ],

            'comma-nested-indent' => [
                <<<'CODE'
                <?php
                class UserService {
                    public function findActiveUsersByDepartment(string $departmentName, int $limit = 50, int $offset = 0) : array {}
                }
                CODE,
                <<<'EXPECT'
                <?php
                class UserService
                {
                    public function findActiveUsersByDepartment(
                        string $departmentName,
                        int $limit = 50,
                        int $offset = 0,
                    ) : array
                    {
                    }
                }

                EXPECT,
            ],

            'comma-array-arrows-assoc' => [
                <<<'CODE'
                <?php
                $config = ["database_host" => $hostAddress, "database_port" => $portNumber, "database_name" => $databaseName];
                CODE,
                <<<'EXPECT'
                <?php

                $config = [
                    "database_host" => $hostAddress,
                    "database_port" => $portNumber,
                    "database_name" => $databaseName,
                ];

                EXPECT,
            ],

            'comma-reentrant-operator' => [
                <<<'CODE'
                <?php
                processData($alphaCondition && $bravoCondition && $charlieCondition, $deltaCondition || $echoCondition || $foxtrotCondition, $golfValue ?? $hotelValue);
                CODE,
                <<<'EXPECT'
                <?php

                processData(
                    $alphaCondition && $bravoCondition && $charlieCondition,
                    $deltaCondition || $echoCondition || $foxtrotCondition,
                    $golfValue ?? $hotelValue,
                );

                EXPECT,
            ],

            'fluent-chain' => [
                <<<'CODE'
                <?php
                $response = $httpClient->withHeaders($headers)->withTimeout(30)->sendRequest($request)->getBody();
                CODE,
                <<<'EXPECT'
                <?php

                $response = $httpClient->withHeaders($headers)
                    ->withTimeout(30)
                    ->sendRequest($request)
                    ->getBody();

                EXPECT,
            ],

            'fluent-nullsafe' => [
                <<<'CODE'
                <?php
                $result = $container->getService("auth")?->getUser()?->getProfile()->getDisplayName()->toString();
                CODE,
                <<<'EXPECT'
                <?php

                $result = $container->getService("auth")
                    ?->getUser()
                    ?->getProfile()
                    ->getDisplayName()
                    ->toString();

                EXPECT,
            ],

            'operator-boolean-chain' => [
                <<<'CODE'
                <?php
                $isValid = $hasPermission && $isAuthenticated && $isNotExpired && $hasValidToken && $isNotBlocked;
                CODE,
                <<<'EXPECT'
                <?php

                $isValid = $hasPermission
                    && $isAuthenticated
                    && $isNotExpired
                    && $hasValidToken
                    && $isNotBlocked;

                EXPECT,
            ],

            'operator-concat-chain' => [
                <<<'CODE'
                <?php
                $message = "Hello " . $firstName . " " . $lastName . ", welcome to " . $applicationName . "!";
                CODE,
                <<<'EXPECT'
                <?php

                $message = "Hello "
                    . $firstName
                    . " "
                    . $lastName
                    . ", welcome to "
                    . $applicationName
                    . "!";

                EXPECT,
            ],

            'operator-coalesce-chain' => [
                <<<'CODE'
                <?php
                $result = $valueAlpha ?? $valueBravo ?? $valueCharlie ?? $valueDelta ?? $valueEcho ?? $valueFoxtrot;
                CODE,
                <<<'EXPECT'
                <?php

                $result = $valueAlpha
                    ?? $valueBravo
                    ?? $valueCharlie
                    ?? $valueDelta
                    ?? $valueEcho
                    ?? $valueFoxtrot;

                EXPECT,
            ],

            // Fluent chain where a middle call has enough args to trigger comma split
            'fluent-then-comma-args' => [
                <<<'CODE'
                <?php
                $result = $repository->findByStatus("active")->filterBy($conditionAlpha, $conditionBravo, $conditionCharlie)->sortBy("name")->paginate(25);
                CODE,
                <<<'EXPECT'
                <?php

                $result = $repository->findByStatus("active")
                    ->filterBy($conditionAlpha, $conditionBravo, $conditionCharlie)
                    ->sortBy("name")
                    ->paginate(25);

                EXPECT,
            ],

            // Fluent chain then comma split on the last call
            'fluent-trailing-comma' => [
                <<<'CODE'
                <?php
                $result = $service->authenticate($credentials)->authorize($resource)->execute($paramAlpha, $paramBravo, $paramCharlie, $paramDelta);
                CODE,
                <<<'EXPECT'
                <?php

                $result = $service->authenticate($credentials)
                    ->authorize($resource)
                    ->execute($paramAlpha, $paramBravo, $paramCharlie, $paramDelta);

                EXPECT,
            ],

            // Fluent first, then one call's args trigger comma split
            'fluent-first-then-comma' => [
                <<<'CODE'
                <?php
                $query = $database->table("users")->select($columnAlpha, $columnBravo, $columnCharlie, $columnDelta)->where("active", true)->orderBy("name")->get();
                CODE,
                <<<'EXPECT'
                <?php

                $query = $database->table("users")
                    ->select($columnAlpha, $columnBravo, $columnCharlie, $columnDelta)
                    ->where("active", true)
                    ->orderBy("name")
                    ->get();

                EXPECT,
            ],

            // P1 outer with nested calls as elements
            'comma-nested-calls' => [
                <<<'CODE'
                <?php
                $result = outerFunction(innerFunctionAlpha($alphaArgOne, $alphaArgTwo, $alphaArgThree), innerFunctionBravo($bravoArgOne, $bravoArgTwo, $bravoArgThree));
                CODE,
                <<<'EXPECT'
                <?php

                $result = outerFunction(
                    innerFunctionAlpha($alphaArgOne, $alphaArgTwo, $alphaArgThree),
                    innerFunctionBravo($bravoArgOne, $bravoArgTwo, $bravoArgThree),
                );

                EXPECT,
            ],

            // P1 array with P3 operator expressions as values
            'comma-array-operator-values' => [
                <<<'CODE'
                <?php
                $conditions = [$alphaValue && $bravoValue && $charlieValue, $deltaValue || $echoValue || $foxtrotValue, $golfValue ?? $hotelValue ?? $indiaValue];
                CODE,
                <<<'EXPECT'
                <?php

                $conditions = [
                    $alphaValue && $bravoValue && $charlieValue,
                    $deltaValue || $echoValue || $foxtrotValue,
                    $golfValue ?? $hotelValue ?? $indiaValue,
                ];

                EXPECT,
            ],

            // P2 static chain with P1 array arg
            'fluent-static-comma-array' => [
                <<<'CODE'
                <?php
                $records = UserModel::query()->where("department", $departmentName)->whereIn("status", [$statusAlpha, $statusBravo, $statusCharlie])->get();
                CODE,
                <<<'EXPECT'
                <?php

                $records = UserModel::query()
                    ->where("department", $departmentName)
                    ->whereIn("status", [$statusAlpha, $statusBravo, $statusCharlie])
                    ->get();

                EXPECT,
            ],

            // Return with P3 inside function body
            'return-operator' => [
                <<<'CODE'
                <?php
                function check() { return $hasAlphaPermission && $hasBravoPermission && $hasCharliePermission && $hasDeltaPermission; }
                CODE,
                <<<'EXPECT'
                <?php
                function check()
                {
                    return $hasAlphaPermission
                        && $hasBravoPermission
                        && $hasCharliePermission
                        && $hasDeltaPermission;
                }

                EXPECT,
            ],

            // Class method with P1 params, body has P2 return
            'method-comma-return-fluent' => [
                <<<'CODE'
                <?php
                class Processor { public function transform(string $inputData, callable $transformerCallback, array $transformerOptions) : TransformResult { return $this->pipeline->prepare($inputData)->apply($transformerCallback)->finalize(); } }
                CODE,
                <<<'EXPECT'
                <?php
                class Processor
                {
                    public function transform(
                        string $inputData,
                        callable $transformerCallback,
                        array $transformerOptions,
                    ) : TransformResult
                    {
                        return $this->pipeline
                            ->prepare($inputData)
                            ->apply($transformerCallback)
                            ->finalize();
                    }
                }

                EXPECT,
            ],

            // Two independent chains at 88-char: each chain's first split is skipped
            'fluent-multi-chain-assign' => [
                <<<'CODE'
                <?php
                class Foo { public function bar() { $this->longPropertyName = $this->veryLongMethodAlpha()->veryLongMethodBravo()->veryLongMethodCharlie(); } }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public function bar()
                    {
                        $this->longPropertyName = $this->veryLongMethodAlpha()
                            ->veryLongMethodBravo()
                            ->veryLongMethodCharlie();
                    }
                }

                EXPECT,
            ],

            // Static property chain at 88-char: ::$prop is part of the chain, not a new start
            'fluent-static-prop-88' => [
                <<<'CODE'
                <?php
                class Foo { public function bar() { $result = SomeClassName::$longStaticProperty->veryLongMethodAlpha()->veryLongMethodBravo(); } }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public function bar()
                    {
                        $result = SomeClassName::$longStaticProperty
                            ->veryLongMethodAlpha()
                            ->veryLongMethodBravo();
                    }
                }

                EXPECT,
            ],

            // $this in array argument not confused with outer static chain
            'fluent-this-in-array-arg' => [
                <<<'CODE'
                <?php
                class Foo { public function bar() { $payload = Payload::updated(['result' => $this->veryLongMethodName(fn () : string => $this->anotherMethodName($source, $target))]); } }
                CODE,
                <<<'EXPECT'
                <?php
                class Foo
                {
                    public function bar()
                    {
                        $payload = Payload::updated(
                            [
                                'result' => $this->veryLongMethodName(
                                    fn () : string => $this->anotherMethodName($source, $target),
                                ),
                            ],
                        );
                    }
                }

                EXPECT,
            ],

            'closure-arg-params-fit-after-args-split' => [
                <<<'CODE'
                <?php
                $this->reclassifyNextIdentifierBeforeTheGivenText(function (int $keywordOffset) use ($text) : bool { return true; });
                CODE,
                <<<'EXPECT'
                <?php

                $this->reclassifyNextIdentifierBeforeTheGivenText(
                    function (int $keywordOffset) use ($text) : bool {
                        return true;
                    },
                );

                EXPECT,
            ],

            'catch-types-split-without-trailing-comma' => [
                <<<'CODE'
                <?php
                try { foo(); } catch (FirstVeryLongExceptionName | SecondVeryLongExceptionName | ThirdLongName $exception) { bar(); }
                CODE,
                <<<'EXPECT'
                <?php
                try {
                    foo();
                } catch (
                    FirstVeryLongExceptionName|SecondVeryLongExceptionName|ThirdLongName $exception
                ) {
                    bar();
                }

                EXPECT,
            ],

            // Constructor promotion with trailing comma and rejoinOrphanBefore
            'comma-promoted-trailing-comma' => [
                <<<'CODE'
                <?php
                class Config { public function __construct(private readonly string $databaseHost, private readonly int $databasePort, private readonly string $databaseName, private readonly string $databaseUser,) {} }
                CODE,
                <<<'EXPECT'
                <?php
                class Config
                {
                    public function __construct(
                        private readonly string $databaseHost,
                        private readonly int $databasePort,
                        private readonly string $databaseName,
                        private readonly string $databaseUser,
                    ) {
                    }
                }

                EXPECT,
            ],

        ];
    }

    /** @return array<string, array{string}> */
    public static function provideAssignmentOperator() : array
    {
        return [
            '=' => ['='],
            '.=' => ['.='],
            '+=' => ['+='],
            '-=' => ['-='],
            '*=' => ['*='],
            '/=' => ['/='],
            '%=' => ['%='],
            '**=' => ['**='],
            '&=' => ['&='],
            '|=' => ['|='],
            '^=' => ['^='],
            '<<=' => ['<<='],
            '>>=' => ['>>='],
            '??=' => ['??='],
        ];
    }

    /**
     * @param array<string, list<'same_line'|'next_line'>> $annotationScopes
     */
    private function assertSplit(
        string $code,
        string $expect,
        int $lineLen,
        array $annotationScopes = [],
    ) : void
    {
        $styler = new Styler(
            new TestFormat(
                lineLen: $lineLen,
                rules: [
                    MergeParenBrace::class,
                    NormalizeTrailingCommas::class,
                    RemoveTrailingBlankLines::class,
                ],
                annotationScopes: $annotationScopes,
            ),
        );

        $actual = $styler($code);
        $this->assertSame($expect, $actual);
    }

    #[DataProvider('provide44')]
    public function test44(string $code, string $expect) : void
    {
        $this->assertSplit($code, $expect, 44);
    }

    #[DataProvider('provide88')]
    public function test88(string $code, string $expect) : void
    {
        $this->assertSplit($code, $expect, 88);
    }

    #[DataProvider('provideAssignmentOperator')]
    public function testCommentAfterAssignmentIndentsValue(string $operator) : void
    {
        $this->assertSplit(
            "<?php\n\$x {$operator}\n// c\n\$y;",
            "<?php\n\$x {$operator}\n    // c\n    \$y;\n",
            88,
        );
    }

    public function testAddedAnnotationScope() : void
    {
        $this->assertSplit(
            <<<'CODE'
            <?php
            $result = foo($alphaaaa, $bravoooo); // @tool-ignore
            // tool:skip
            assert($alphaaaaaa || $bravoooooo || $charlie);
            CODE,
            <<<'EXPECT'
            <?php
            $result = foo($alphaaaa, $bravoooo); // @tool-ignore
            // tool:skip
            assert($alphaaaaaa || $bravoooooo || $charlie);

            EXPECT,
            44,
            ['@tool-ignore' => ['same_line'], 'tool:skip' => ['next_line']],
        );
    }

    public function testRemovedAnnotationScope() : void
    {
        $this->assertSplit(
            <<<'CODE'
            <?php
            // @phpstan-ignore booleanOr.alwaysTrue
            assert($alphaaaaaa || $bravoooooo || $charlie);
            CODE,
            <<<'EXPECT'
            <?php
            // @phpstan-ignore booleanOr.alwaysTrue
            assert(
                $alphaaaaaa || $bravoooooo || $charlie,
            );

            EXPECT,
            44,
            ['@phpstan-ignore' => []],
        );
    }
}
