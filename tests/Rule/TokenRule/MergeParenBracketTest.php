<?php
declare(strict_types=1);

namespace PhpStyler\Rule\TokenRule;

use PhpStyler\Format\DeclarationFormat;
use PhpStyler\Rule\LineRule\RemoveTrailingBlankLines;
use PhpStyler\Styler;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class MergeParenBracketTest extends TestCase
{
    /** @return array<string, array{0: string, 1: string}> */
    public static function provide() : array
    {
        return [
            'array-arg-hugs-the-paren' => [
                <<<'CODE'
                <?php
                $foo = $this->someLongMethodName(['class' => $value, 'other' => $otherValue, 'more' => 1]);
                CODE,
                <<<'EXPECT'
                <?php

                $foo = $this->someLongMethodName([
                    'class' => $value,
                    'other' => $otherValue,
                    'more' => 1,
                ]);

                EXPECT,
            ],
            'array-in-closure-body' => [
                <<<'CODE'
                <?php
                $foo = $this->someLongMethodName(static function ($v) { return ['class' => $v]; });
                CODE,
                <<<'EXPECT'
                <?php

                $foo = $this->someLongMethodName(
                    static function ($v) {
                        return ['class' => $v];
                    },
                );

                EXPECT,
            ],
            'array-in-interpolated-string' => [
                <<<'CODE'
                <?php
                $foo = $this->someLongMethodName("the value of the item in the list is {$item['value']} now");
                CODE,
                <<<'EXPECT'
                <?php

                $foo = $this->someLongMethodName(
                    "the value of the item in the list is {$item['value']} now",
                );

                EXPECT,
            ],
            'element-access-arg' => [
                <<<'CODE'
                <?php
                $foo = $this->someLongMethodName($arguments['coverageCacheDirectoryForTheAnalysis']);
                CODE,
                <<<'EXPECT'
                <?php

                $foo = $this->someLongMethodName(
                    $arguments['coverageCacheDirectoryForTheAnalysis'],
                );

                EXPECT,
            ],
        ];
    }

    #[DataProvider('provide')]
    public function test(string $code, string $expect) : void
    {
        $styler = new Styler(
            new DeclarationFormat(rules: [
                MergeParenBracket::class,
                RemoveTrailingBlankLines::class,
            ]),
        );

        $actual = $styler($code);
        $this->assertSame($expect, $actual);
    }
}
