<?php
declare(strict_types=1);

namespace PhpStyler\Format\Vendor;

use PhpStyler\Format\DeclarationFormat;
use PhpStyler\Rule\LineRule;
use PhpStyler\Rule\TokenRule;
use PhpStyler\Token;

class DoctrineFormat extends DeclarationFormat
{
    /**
     * @inheritdoc
     */
    public array $parseAs = [
        Token\TList::class => Token\TListAsArray::class,
        Token\TArray::class => Token\TArrayAsShort::class,
        Token\TLogicalAnd::class => Token\TLogicalAndAsBooleanAnd::class,
        Token\TLogicalOr::class => Token\TLogicalOrAsBooleanOr::class,
        Token\TElse::class => Token\TElseAsElseIf::class,
        Token\TStringLiteral::class => Token\TStringLiteralAsSingleQuote::class,
        Token\THeredocStart::class => Token\THeredocStartAsNowdoc::class,
        Token\TSemicolon::class => Token\TSemicolonSkipRepeats::class,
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
        TokenRule\NormalizeTypeOrder::class => [
            'order' => ['*', Token\TNull::class],
        ],
        TokenRule\MergeParenBracket::class => [],
        TokenRule\ConvertFromYodaConditions::class => [],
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
        $doctrineStyles = [
            Token\TNot::class => ['spaceAfter' => true],
            Token\TIntCast::class => ['spaceAfter' => true],
            Token\TBoolCast::class => ['spaceAfter' => true],
            Token\TStringCast::class => ['spaceAfter' => true],
            Token\TArrayCast::class => ['spaceAfter' => true],
            Token\TObjectCast::class => ['spaceAfter' => true],
            Token\TDoubleCast::class => ['spaceAfter' => true],
            Token\TUnsetCast::class => ['spaceAfter' => true],
            Token\TPostIncrement::class => [
                'spaceBefore' => false,
                'spaceAfter' => false,
            ],
            Token\TPostDecrement::class => [
                'spaceBefore' => false,
                'spaceAfter' => false,
            ],
            Token\TPreIncrement::class => [
                'spaceBefore' => false,
                'spaceAfter' => false,
            ],
            Token\TPreDecrement::class => [
                'spaceBefore' => false,
                'spaceAfter' => false,
            ],
            Token\TReturn::class => ['blankLineBefore' => true],
            Token\TThrow::class => ['blankLineBefore' => true],
            Token\TYield::class => ['blankLineBefore' => true],
            Token\TYieldFrom::class => ['blankLineBefore' => true],
        ];

        foreach ($styles as $class => $args) {
            $doctrineStyles[$class] = array_merge(
                $doctrineStyles[$class] ?? [],
                $args,
            );
        }

        parent::__construct(
            eol: $eol,
            lineLen: $lineLen,
            indentLen: $indentLen,
            indentTab: $indentTab,
            styles: $doctrineStyles,
            rules: $rules,
            annotationScopes: $annotationScopes,
        );

        $this->setReturnTypeColonSpacing(false);
    }
}
