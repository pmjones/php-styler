<?php
declare(strict_types=1);

namespace PhpStyler;

use PhpStyler\Format\DeclarationFormat;
use PhpStyler\Rule\LineRule\InsertBlankLinesAroundSplits;
use PhpStyler\Token;

class TestFormat extends DeclarationFormat
{
    public array $parseAs = [
        Token\TElse::class => Token\TElseAsElseIf::class,
    ];

    public array $rules = [
        InsertBlankLinesAroundSplits::class => [],
    ];

    /**
     * @param array<class-string<\PhpStyler\Token\AToken>, class-string<\PhpStyler\Token\AToken>> $parseAs
     * @param array<string, list<'same_line'|'next_line'>> $annotationScopes
     */
    public function __construct(
        int $lineLen = 88,
        array $rules = [],
        array $parseAs = [],
        array $annotationScopes = [],
    ) {
        parent::__construct(
            lineLen: $lineLen,
            rules: $rules,
            parseAs: $parseAs,
            annotationScopes: $annotationScopes,
        );
    }
}
