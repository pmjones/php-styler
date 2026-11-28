<?php
declare(strict_types=1);

namespace PhpStyler\Format\Vendor;

use PhpStyler\Format\DeclarationFormat;
use PhpStyler\Rule\LineRule;
use PhpStyler\Rule\TokenRule;
use PhpStyler\Token;

class Percs30Format extends DeclarationFormat
{
    /**
     * @inheritdoc
     */
    public array $parseAs = [
        Token\TList::class => Token\TListAsArray::class,
        Token\TArray::class => Token\TArrayAsShort::class,
        Token\TElse::class => Token\TElseAsElseIf::class,
        Token\THeredocStart::class => Token\THeredocStartAsNowdoc::class,
        Token\TPhpClosingTag::class => Token\TPhpClosingTagRemoved::class,
        Token\TVariable::class => Token\TVariableWithExplicitInterpolation::class,
    ];

    /**
     * @inheritdoc
     */
    public array $rules = [
        TokenRule\RemoveBom::class => [],
        TokenRule\RemoveEmptyAnonymousClassParens::class => [],
        TokenRule\RemoveEmptyAttributeParens::class => [],
        TokenRule\InsertNewParens::class => [],
        TokenRule\RemoveLanguageConstructParens::class => [],
        TokenRule\ExpandGroupedImports::class => [],
        TokenRule\ExpandPropertyDeclarations::class => [],
        TokenRule\ExpandConstDeclarations::class => [],
        TokenRule\ConvertVarToPublic::class => [],
        TokenRule\InsertPublicVisibility::class => [],
        TokenRule\NormalizeModifierOrder::class => [],
        TokenRule\NormalizeImports::class => [],
        TokenRule\NormalizeTypeOrder::class => [],
        TokenRule\MergeParenBracket::class => [],
        TokenRule\CollapseEmptyBody::class => [],
        TokenRule\NormalizeTrailingCommas::class => [],
        LineRule\InsertBlankLinesAroundSplits::class => [],
        LineRule\NormalizeMemberSpacing::class => [],
        LineRule\MergeParenBrace::class => [],
        LineRule\RemoveTrailingBlankLines::class => [],
    ];

    /**
     * @inheritdoc
     */
    public function __construct(
        string $eol = "\n",
        int $lineLen = 120,
        int $indentLen = 4,
        bool $indentTab = false,
        array $styles = [],
        array $rules = [],
        array $annotationScopes = [],
    ) {
        $percsStyles = [
            Token\TPhpOpeningTagInline::class => [
                'spaceAfter' => false,
                'lineBreakAfter' => true,
            ],
        ];

        foreach ($styles as $class => $args) {
            $percsStyles[$class] = array_merge($percsStyles[$class] ?? [], $args);
        }

        parent::__construct(
            eol: $eol,
            lineLen: $lineLen,
            indentLen: $indentLen,
            indentTab: $indentTab,
            styles: $percsStyles,
            rules: $rules,
            annotationScopes: $annotationScopes,
        );

        $this->setReturnTypeColonSpacing(false);
    }
}
