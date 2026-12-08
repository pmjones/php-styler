<?php
declare(strict_types=1);

namespace PhpStyler\Format;

use PhpStyler\Rule\LineRule;
use PhpStyler\Rule\LineRule\ALineRule;
use PhpStyler\Rule\TokenRule;
use PhpStyler\Rule\TokenRule\ATokenRule;
use PhpStyler\Token;

/**
 * @phpstan-import-type styles_array from AFormat
 * @phpstan-import-type parse_as_array from AFormat
 * @phpstan-import-type annotation_scopes_array from AFormat
 */
class PlainFormat extends AFormat
{
    /**
     * @var styles_array
     * @php-styler-expansive
     */
    public array $styles = [
        Token\TAbstractMagicMethodEndSemicolon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineAfter' => true,
        ],
        Token\TAbstractMethodEndSemicolon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineAfter' => true,
        ],
        Token\TAmpersandNotFollowedByVarOrVararg::class => [
            'spaceAfter' => true,
        ],
        Token\TAnonymousClass::class => [
            'spaceAfter' => true,
        ],
        Token\TAnonymousClassArgsClosingParen::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TAnonymousClassClosingBrace::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
        ],
        Token\TAnonymousClassOpeningBrace::class => [
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TAnonymousFunction::class => [
            'spaceAfter' => true,
        ],
        Token\TAnonymousFunctionClosingBrace::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
        ],
        Token\TAnonymousFunctionOpeningBrace::class => [
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TArgsClosingParen::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TArgsComma::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TArgsOpeningParen::class => [
            'spaceBefore' => false,
        ],
        Token\TKeywordArgsOpeningParen::class => [
            'spaceBefore' => false,
        ],
        Token\TKeywordArgsClosingParen::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TArray::class => [
            'spaceAfter' => true,
            'case' => 'strtolower',
        ],
        Token\TArrayClosingBracket::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TArrayComma::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TArrayConstruct::class => [
            'spaceAfter' => false,
            'case' => 'strtolower',
        ],
        Token\TArrayConstructClosingParen::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TArrayConstructOpeningParen::class => [
            'spaceBefore' => false,
        ],
        Token\TArrayElementClosingBracket::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TArrayElementOpeningBracket::class => [
            'spaceBefore' => false,
        ],
        Token\TAs::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
        ],
        Token\TAssign::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
        ],
        Token\TAssignConst::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
        ],
        Token\TAssignDefault::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
        ],
        Token\TAssignDirective::class => [
            'spaceBefore' => false,
            'spaceAfter' => false,
        ],
        Token\TAssignProperty::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
        ],
        Token\TAttributeClosingBracket::class => [
            'spaceBefore' => false,
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TBacktickClosing::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TBinaryMinus::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
        ],
        Token\TBinaryPlus::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
        ],
        Token\TBitwiseAnd::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
        ],
        Token\TBitwiseOr::class => [
            'spaceAfter' => true,
        ],
        Token\TBlockClosingBrace::class => [
            'spaceBefore' => false,
            'lineBreakAfter' => true,
            'blankLineBefore' => false,
        ],
        Token\TBlockOpeningBrace::class => [
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TCase::class => [
            'spaceAfter' => true,
        ],
        Token\TCaseAfterCase::class => [
            'spaceAfter' => true,
        ],
        Token\TCaseColon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TCaseFallthroughColon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'lineBreakAfter' => true,
        ],
        Token\TCatch::class => [
            'spaceAfter' => true,
        ],
        Token\TCatchClosingBrace::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
            'blankLineAfter' => true,
        ],
        Token\TCatchClosingParen::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TCatchContinuationBrace::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
            'blankLineBefore' => false,
        ],
        Token\TCatchOpeningBrace::class => [
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TClass::class => [
            'spaceAfter' => true,
        ],
        Token\TClassClosingBrace::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
            'blankLineAfter' => true,
        ],
        Token\TClassName::class => [
            'spaceAfter' => true,
        ],
        Token\TClassOpeningBrace::class => [
            'lineBreakBefore' => true,
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TClasslikeClosingBrace::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
            'blankLineAfter' => true,
        ],
        Token\TClasslikeOpeningBrace::class => [
            'lineBreakBefore' => true,
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TClosingBrace::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TClosingParen::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TCommentHashed::class => [
            'lineBreakBefore' => true,
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TCommentHashedBlankLine::class => [
            'spaceBefore' => true,
            'blankLineAfter' => true,
        ],
        Token\TCommentHashedLineBreak::class => [
            'spaceBefore' => true,
            'lineBreakAfter' => true,
        ],
        Token\TCommentHashedMidStatement::class => [
            'spaceAfter' => true,
        ],
        Token\TCommentSlashed::class => [
            'lineBreakBefore' => true,
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TCommentSlashedBlankLine::class => [
            'spaceBefore' => true,
            'blankLineAfter' => true,
        ],
        Token\TCommentSlashedLineBreak::class => [
            'spaceBefore' => true,
            'lineBreakAfter' => true,
        ],
        Token\TCommentSlashedMidStatement::class => [
            'spaceAfter' => true,
        ],
        Token\TCommentStarred::class => [
            'lineBreakBefore' => true,
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TCommentStarredBlankLine::class => [
            'spaceBefore' => true,
            'blankLineAfter' => true,
        ],
        Token\TCommentStarredLineBreak::class => [
            'spaceBefore' => true,
            'lineBreakAfter' => true,
        ],
        Token\TCommentStarredMidStatement::class => [
            'spaceAfter' => true,
        ],
        Token\TConst::class => [
            'spaceAfter' => true,
        ],
        Token\TConstComma::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TConstEndSemicolon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineAfter' => true,
        ],
        Token\TConstName::class => [
            'spaceAfter' => true,
        ],
        Token\TConstantName::class => [
            'spaceAfter' => true,
        ],
        Token\TContinuationBraceless::class => [
            'spaceAfter' => true,
            'blankLineBefore' => false,
        ],
        Token\TCurlyClose::class => [
            'spaceBefore' => false,
            'spaceAfter' => false,
        ],
        Token\TCurlyOpen::class => [
            'spaceBefore' => false,
            'spaceAfter' => false,
        ],
        Token\TDeclare::class => [
            'spaceAfter' => true,
        ],
        Token\TDeclareClosingBrace::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
            'lineBreakAfter' => true,
        ],
        Token\TDeclareColon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TDeclareDirective::class => [
            'spaceAfter' => false,
        ],
        Token\TDeclareDirectivesClosingParen::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TDeclareDirectivesComma::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TDeclareDirectivesOpeningParen::class => [
            'spaceBefore' => false,
        ],
        Token\TDeclareEndSemicolon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineAfter' => true,
        ],
        Token\TDeclareOpeningBrace::class => [
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TDefault::class => [
            'spaceAfter' => true,
        ],
        Token\TDefaultAfterCase::class => [
            'spaceAfter' => true,
        ],
        Token\TDefaultCase::class => [
            'spaceAfter' => true,
        ],
        Token\TDo::class => [
            'spaceAfter' => true,
        ],
        Token\TDoContinuationBrace::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
            'blankLineBefore' => false,
        ],
        Token\TDoOpeningBrace::class => [
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TDocComment::class => [
            'lineBreakAfter' => true,
            'blankLineBefore' => true,
            'blankLineAfter' => false,
        ],
        Token\TDocCommentBlankLine::class => [
            'spaceBefore' => true,
            'blankLineAfter' => true,
        ],
        Token\TDocCommentInList::class => [
            'lineBreakAfter' => true,
            'blankLineBefore' => null,
            'blankLineAfter' => null,
        ],
        Token\TDocCommentInStatement::class => [
            'lineBreakBefore' => true,
            'lineBreakAfter' => true,
            'blankLineBefore' => null,
            'blankLineAfter' => null,
        ],
        Token\TDocCommentLineBreak::class => [
            'spaceBefore' => true,
            'lineBreakAfter' => true,
        ],
        Token\TDocCommentMidStatement::class => [
            'spaceAfter' => true,
        ],
        Token\TDollarCloseCurlyBraces::class => [
            'spaceBefore' => false,
            'spaceAfter' => false,
        ],
        Token\TDollarOpenCurlyBraces::class => [
            'spaceBefore' => false,
            'spaceAfter' => false,
        ],
        Token\TDotNextToNumber::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
        ],
        Token\TDoubleArrow::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
        ],
        Token\TDoubleQuoteClosing::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TDynamicMemberClosingBrace::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TDynamicVariableClosingBrace::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TEcho::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
        ],
        Token\TEchoComma::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TEchoEndSemicolon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'lineBreakAfter' => true,
        ],
        Token\TEllipsis::class => [
            'spaceAfter' => true,
        ],
        Token\TElse::class => [
            'spaceAfter' => true,
        ],
        Token\TElseClosingBrace::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
            'blankLineAfter' => true,
        ],
        Token\TElseClosingBraceless::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
            'lineBreakAfter' => true,
        ],
        Token\TElseColon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TElseOpeningBrace::class => [
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TElseif::class => [
            'spaceAfter' => true,
        ],
        Token\TElseifClosingBrace::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
            'blankLineAfter' => true,
        ],
        Token\TElseifClosingBraceless::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
            'lineBreakAfter' => true,
        ],
        Token\TElseifClosingParen::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TElseifColon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TElseifContinuationBrace::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
            'blankLineBefore' => false,
        ],
        Token\TElseifContinuationBraceless::class => [
            'spaceAfter' => true,
            'blankLineBefore' => false,
        ],
        Token\TElseifOpeningBrace::class => [
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TElvisColon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TElvisEndSemicolon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'lineBreakAfter' => true,
        ],
        Token\TEncapsedArrayElementClosingBracket::class => [
            'spaceBefore' => false,
            'spaceAfter' => false,
        ],
        Token\TEncapsedArrayElementOpeningBracket::class => [
            'spaceBefore' => false,
            'spaceAfter' => false,
        ],
        Token\TEncapsedNullsafeObjectOperator::class => [
            'spaceBefore' => false,
            'spaceAfter' => false,
        ],
        Token\TEncapsedObjectOperator::class => [
            'spaceBefore' => false,
            'spaceAfter' => false,
        ],
        Token\TEncapsedPropertyAccessName::class => [
            'spaceBefore' => false,
            'spaceAfter' => false,
        ],
        Token\TEncapsedVariable::class => [
            'spaceBefore' => false,
            'spaceAfter' => false,
        ],
        Token\TEnddeclare::class => [
            'spaceAfter' => true,
            'blankLineBefore' => false,
        ],
        Token\TEndfor::class => [
            'spaceAfter' => true,
            'blankLineBefore' => false,
        ],
        Token\TEndforeach::class => [
            'spaceAfter' => true,
            'blankLineBefore' => false,
        ],
        Token\TEndif::class => [
            'spaceAfter' => true,
            'blankLineBefore' => false,
        ],
        Token\TEndswitch::class => [
            'spaceAfter' => true,
            'blankLineBefore' => false,
        ],
        Token\TEndwhile::class => [
            'spaceAfter' => true,
            'blankLineBefore' => false,
        ],
        Token\TEnum::class => [
            'spaceAfter' => true,
        ],
        Token\TEnumCase::class => [
            'spaceAfter' => true,
        ],
        Token\TEnumCaseEndSemicolon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineAfter' => true,
        ],
        Token\TEnumCaseName::class => [
            'spaceAfter' => true,
        ],
        Token\TEnumClosingBrace::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
            'blankLineAfter' => true,
        ],
        Token\TEnumName::class => [
            'spaceAfter' => true,
        ],
        Token\TEnumOpeningBrace::class => [
            'lineBreakBefore' => true,
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TDnfClosingParen::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TExpressionClosingParen::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TExtendsComma::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TFalse::class => [
            'case' => 'strtolower',
        ],
        Token\TFinally::class => [
            'spaceAfter' => true,
        ],
        Token\TFinallyClosingBrace::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
            'blankLineAfter' => true,
        ],
        Token\TFinallyOpeningBrace::class => [
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TFirstClassCallableEllipsis::class => [
            'spaceAfter' => true,
        ],
        Token\TFn::class => [
            'spaceAfter' => true,
        ],
        Token\TFnDoubleArrow::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
        ],
        Token\TFnEndSemicolon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'lineBreakAfter' => true,
        ],
        Token\TFor::class => [
            'spaceAfter' => true,
        ],
        Token\TForClosingBrace::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
            'blankLineAfter' => true,
        ],
        Token\TForClosingBraceless::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
            'lineBreakAfter' => true,
        ],
        Token\TForClosingParen::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TForColon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TForComma::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TForEndSemicolon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'lineBreakAfter' => true,
        ],
        Token\TForOpeningBrace::class => [
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TForSemicolon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TForeach::class => [
            'spaceAfter' => true,
        ],
        Token\TForeachAs::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
        ],
        Token\TForeachClosingBrace::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
            'blankLineAfter' => true,
        ],
        Token\TForeachClosingBraceless::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
            'lineBreakAfter' => true,
        ],
        Token\TForeachClosingParen::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TForeachColon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TForeachEndSemicolon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'lineBreakAfter' => true,
        ],
        Token\TForeachOpeningBrace::class => [
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TFullyQualifiedName::class => [
            'spaceAfter' => true,
        ],
        Token\TFunction::class => [
            'spaceAfter' => true,
        ],
        Token\TMagicMethod::class => [
            'spaceAfter' => true,
        ],
        Token\TFunctionCallFullyQualified::class => [
            'spaceAfter' => true,
        ],
        Token\TFunctionCallName::class => [
            'spaceAfter' => true,
        ],
        Token\TFunctionCallQualified::class => [
            'spaceAfter' => true,
        ],
        Token\TFunctionCallRelative::class => [
            'spaceAfter' => true,
        ],
        Token\TFunctionClosingBrace::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
            'blankLineAfter' => true,
        ],
        Token\TMagicMethodClosingBrace::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
            'blankLineAfter' => true,
        ],
        Token\TFunctionOpeningBrace::class => [
            'lineBreakBefore' => true,
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TGlobal::class => [
            'spaceAfter' => true,
        ],
        Token\TGlobalComma::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TGlobalEndSemicolon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'lineBreakAfter' => true,
        ],
        Token\TGotoLabel::class => [
            'spaceAfter' => true,
        ],
        Token\TGotoLabelColon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'lineBreakAfter' => true,
        ],
        Token\THaltCompiler::class => [
            'spaceAfter' => true,
        ],
        Token\THaltCompilerSemicolon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\THeredocEnd::class => [
            'spaceAfter' => true,
        ],
        Token\THeredocStart::class => [
            'spaceBefore' => true,
        ],
        Token\TIf::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
        ],
        Token\TIfClosingBrace::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
            'blankLineAfter' => true,
        ],
        Token\TIfClosingBraceless::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
            'lineBreakAfter' => true,
        ],
        Token\TIfClosingParen::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TIfColon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TIfContinuationBrace::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
            'blankLineBefore' => false,
        ],
        Token\TIfContinuationBraceless::class => [
            'spaceAfter' => true,
            'blankLineBefore' => false,
        ],
        Token\TIfOpeningBrace::class => [
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TImplements::class => [
            'spaceAfter' => true,
        ],
        Token\TImplementsComma::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TInlineAttributeClosingBracket::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TInlineHtml::class => [
            'spaceBefore' => false,
            'spaceAfter' => false,
        ],
        Token\TInsteadofComma::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TInterface::class => [
            'spaceAfter' => true,
        ],
        Token\TInterfaceClosingBrace::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
            'blankLineAfter' => true,
        ],
        Token\TInterfaceName::class => [
            'spaceAfter' => true,
        ],
        Token\TInterfaceOpeningBrace::class => [
            'lineBreakBefore' => true,
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TIntersection::class => [
            'spaceBefore' => false,
            'spaceAfter' => false,
        ],
        Token\TLoopEmptyClosingParen::class => [
            'spaceAfter' => true,
        ],
        Token\TLoopEmptySemicolon::class => [
            'spaceAfter' => true,
        ],
        Token\TMatch::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
        ],
        Token\TMatchArmComma::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TMatchClosingBrace::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
        ],
        Token\TMatchClosingParen::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TMatchDoubleArrow::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
        ],
        Token\TMatchOpeningBrace::class => [
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TMatchReturnComma::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'lineBreakAfter' => true,
        ],
        Token\TMemberDoubleColon::class => [
            'spaceBefore' => false,
            'spaceAfter' => false,
        ],
        Token\TMethodCallName::class => [
            'spaceAfter' => true,
        ],
        Token\TNamedArgColon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TNamedArgName::class => [
            'spaceAfter' => true,
        ],
        Token\TNamespace::class => [
            'spaceAfter' => true,
        ],
        Token\TNamespaceClosingBrace::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
            'lineBreakAfter' => true,
        ],
        Token\TNamespaceConstEndSemicolon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'lineBreakAfter' => true,
        ],
        Token\TNamespaceEndSemicolon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineAfter' => true,
        ],
        Token\TNamespaceOpeningBrace::class => [
            'lineBreakBefore' => true,
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TNull::class => [
            'case' => 'strtolower',
        ],
        Token\TNullsafeObjectOperator::class => [
            'spaceBefore' => false,
            'spaceAfter' => false,
        ],
        Token\TObjectOperator::class => [
            'spaceBefore' => false,
            'spaceAfter' => false,
        ],
        Token\TOpeningBraceless::class => [
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TParamsClosingParen::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TParamsComma::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TPhpOpeningTag::class => [
            'spaceAfter' => true,
            'lineBreakAfter' => true,
        ],
        Token\TPhpOpeningTagInline::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TPhpOpeningTagContinuation::class => [
        ],
        Token\TPhpClosingTagContinuation::class => [
            'spaceBefore' => true,
        ],
        Token\TPhpEchoOpeningTag::class => [
            'spaceAfter' => true,
        ],
        Token\TPhpEchoOpeningTagContinuation::class => [
            'spaceAfter' => true,
        ],
        Token\TPipe::class => [
            'spaceAfter' => true,
        ],
        Token\TPostDecrement::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
        ],
        Token\TPostIncrement::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
        ],
        Token\TPreDecrement::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
        ],
        Token\TPreIncrement::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
        ],
        Token\TPromotedPropertyHooksClosingBrace::class => [
            'spaceBefore' => false,
            'blankLineBefore' => false,
        ],
        Token\TPropertyAccessName::class => [
            'spaceAfter' => true,
        ],
        Token\TPropertyComma::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TPropertyEndSemicolon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineAfter' => true,
        ],
        Token\TPropertyHookGet::class => [
            'spaceAfter' => true,
        ],
        Token\TPropertyHookGetAbstract::class => [
            'spaceAfter' => true,
        ],
        Token\TPropertyHookGetAbstractSemicolon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TPropertyHookGetClosingBrace::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
            'lineBreakAfter' => true,
        ],
        Token\TPropertyHookGetDoubleArrow::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
        ],
        Token\TPropertyHookGetOpeningBrace::class => [
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TPropertyHookGetSemicolon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'lineBreakAfter' => true,
        ],
        Token\TPropertyHookSet::class => [
            'spaceAfter' => true,
        ],
        Token\TPropertyHookSetAbstract::class => [
            'spaceAfter' => true,
        ],
        Token\TPropertyHookSetAbstractSemicolon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TPropertyHookSetClosingBrace::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
            'lineBreakAfter' => true,
        ],
        Token\TPropertyHookSetClosingParen::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TPropertyHookSetDoubleArrow::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
        ],
        Token\TPropertyHookSetOpeningBrace::class => [
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TPropertyHookSetOpeningParen::class => [
            'spaceBefore' => false,
        ],
        Token\TPropertyHookSetSemicolon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'lineBreakAfter' => true,
        ],
        Token\TPropertyHooksClosingBrace::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
            'blankLineAfter' => true,
        ],
        Token\TPropertyHooksOpeningBrace::class => [
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TPropertyHooksAbstractClosingBrace::class => [
            'spaceAfter' => true,
            'blankLineBefore' => false,
            'blankLineAfter' => true,
        ],
        Token\TPropertyHooksAbstractOpeningBrace::class => [
            'spaceAfter' => true,
            'lineBreakAfter' => false,
            'blankLineAfter' => false,
        ],
        Token\TQualifiedName::class => [
            'spaceAfter' => true,
        ],
        Token\TReference::class => [
            'spaceAfter' => false,
        ],
        Token\TRelativeName::class => [
            'spaceAfter' => true,
        ],
        Token\TReturnColon::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
        ],
        Token\TSemicolon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'lineBreakAfter' => true,
        ],
        Token\TDoWhileEndSemicolon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'lineBreakAfter' => true,
        ],
        Token\TSpreadEllipsis::class => [
            'spaceAfter' => false,
        ],
        Token\TStatic::class => [
            'spaceAfter' => true,
        ],
        Token\TStaticBinding::class => [
            'spaceAfter' => true,
        ],
        Token\TStaticComma::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TStaticMemberName::class => [
            'spaceAfter' => true,
        ],
        Token\TStaticMethodCallName::class => [
            'spaceAfter' => true,
        ],
        Token\TStaticType::class => [
            'spaceAfter' => true,
        ],
        Token\TStaticVar::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
        ],
        Token\TStaticVarEndSemicolon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'lineBreakAfter' => true,
        ],
        Token\TString::class => [
            'spaceAfter' => true,
        ],
        Token\TStringFragment::class => [
            'spaceBefore' => false,
            'spaceAfter' => false,
        ],
        Token\TStringNumericIndex::class => [
            'spaceAfter' => false,
        ],
        Token\TSwitch::class => [
            'spaceAfter' => true,
        ],
        Token\TSwitchAfterCaseClosingBrace::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
            'blankLineAfter' => true,
        ],
        Token\TSwitchClosingBrace::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
            'blankLineAfter' => true,
        ],
        Token\TSwitchClosingParen::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TSwitchColon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TSwitchOpeningBrace::class => [
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TTernaryColon::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
        ],
        Token\TTernaryEndSemicolon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'lineBreakAfter' => true,
        ],
        Token\TTernaryQuestion::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
        ],
        Token\TTrait::class => [
            'spaceAfter' => true,
        ],
        Token\TTraitAlias::class => [
            'spaceAfter' => true,
        ],
        Token\TTraitClosingBrace::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
            'blankLineAfter' => true,
        ],
        Token\TTraitName::class => [
            'spaceAfter' => true,
        ],
        Token\TTraitOpeningBrace::class => [
            'lineBreakBefore' => true,
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TTrue::class => [
            'case' => 'strtolower',
        ],
        Token\TTry::class => [
            'spaceAfter' => true,
        ],
        Token\TTryContinuationBrace::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
            'blankLineBefore' => false,
        ],
        Token\TTryOpeningBrace::class => [
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TUnion::class => [
            'spaceBefore' => false,
            'spaceAfter' => false,
        ],
        Token\TUnknownString::class => [
            'spaceAfter' => true,
        ],
        Token\TUnqualifiedName::class => [
            'spaceAfter' => true,
        ],
        Token\TUse::class => [
            'spaceAfter' => true,
        ],
        Token\TUseVariables::class => [
            'spaceAfter' => true,
        ],
        Token\TUseAlias::class => [
            'spaceAfter' => true,
        ],
        Token\TUseAs::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
        ],
        Token\TUseComma::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TUseConst::class => [
            'spaceAfter' => true,
        ],
        Token\TUseEndSemicolon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'lineBreakAfter' => true,
        ],
        Token\TUseFunction::class => [
            'spaceAfter' => true,
        ],
        Token\TUseTrait::class => [
            'spaceAfter' => true,
        ],
        Token\TUseTraitAs::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
        ],
        Token\TUseTraitClosingBrace::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
            'blankLineAfter' => true,
        ],
        Token\TUseTraitComma::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TUseTraitDoubleColon::class => [
            'spaceBefore' => false,
            'spaceAfter' => false,
        ],
        Token\TUseTraitEndSemicolon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineAfter' => true,
        ],
        Token\TUseTraitOpeningBrace::class => [
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TUseVariablesClosingParen::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TUseVariablesComma::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TVariable::class => [
            'spaceAfter' => true,
        ],
        Token\TVariadicEllipsis::class => [
            'spaceAfter' => false,
        ],
        Token\TWhile::class => [
            'spaceAfter' => true,
        ],
        Token\TWhileClosingBrace::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
            'blankLineAfter' => true,
        ],
        Token\TWhileClosingBraceless::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'blankLineBefore' => false,
            'lineBreakAfter' => true,
        ],
        Token\TWhileClosingParen::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
        ],
        Token\TWhileColon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TWhileOpeningBrace::class => [
            'lineBreakAfter' => true,
            'blankLineAfter' => false,
        ],
        Token\TYield::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
        ],
        Token\TYieldDoubleArrow::class => [
            'spaceBefore' => true,
            'spaceAfter' => true,
        ],
        Token\TYieldEndSemicolon::class => [
            'spaceBefore' => false,
            'spaceAfter' => true,
            'lineBreakAfter' => true,
        ],
    ];

    /**
     * @inheritdoc
     */
    public array $rules = [
        TokenRule\RemoveBom::class => [],
        LineRule\InsertBlankLinesAroundSplits::class => [],
        LineRule\MergeParenBrace::class => [],
        LineRule\RemoveTrailingBlankLines::class => [],
    ];

    /**
     * @inheritdoc
     */
    public array $parseAs = [];

    /**
     * @param styles_array $styles
     * @param 'same_line'|'next_line' $classBracePosition
     * @param 'same_line'|'next_line' $functionBracePosition
     * @param 'same_line'|'next_line' $controlBracePosition
     * @param 'lower'|'upper' $keywordCase
     * @param array<int, class-string<ATokenRule|ALineRule>>|array<class-string<ATokenRule|ALineRule>, array<string, mixed>> $rules
     * @param parse_as_array $parseAs
     * @param annotation_scopes_array $annotationScopes
     */
    public function __construct(
        public string $eol = "\n",
        public int $lineLen = 84,
        public int $indentLen = 4,
        public bool $indentTab = false,
        string $classBracePosition = 'same_line',
        string $functionBracePosition = 'same_line',
        string $controlBracePosition = 'same_line',
        string $keywordCase = 'lower',
        bool $concatenationSpacing = true,
        bool $returnTypeColonSpacing = true,
        bool $blankLineAfterBlock = false,
        array $styles = [],
        array $rules = [],
        array $parseAs = [],
        array $annotationScopes = [],
    ) {
        $this->setClassBracePosition($classBracePosition);
        $this->setFunctionBracePosition($functionBracePosition);
        $this->setControlBracePosition($controlBracePosition);
        $this->setKeywordCase($keywordCase);
        $this->setConcatenationSpacing($concatenationSpacing);
        $this->setReturnTypeColonSpacing($returnTypeColonSpacing);
        $this->setBlankLineAfterBlock($blankLineAfterBlock);

        foreach ($styles as $class => $args) {
            $this->styles[$class] ??= [];
            $this->styles[$class] = array_merge($this->styles[$class], $args);
        }

        foreach ($rules as $key => $val) {
            if (is_int($key)) {
                /** @var class-string<ATokenRule|ALineRule> $val */
                $this->rules[$val] = [];
            } else {
                /**
                 * @var class-string<ATokenRule|ALineRule> $key
                 * @var array<string, mixed> $val
                 */
                $this->rules[$key] = $val;
            }
        }

        foreach ($parseAs as $from => $to) {
            $this->parseAs[$from] = $to;
        }

        foreach ($annotationScopes as $annotation => $scopes) {
            $this->annotationScopes[$annotation] = $scopes;
        }
    }

    /**
     * @param 'next_line'|'same_line' $spec
     */
    protected function setClassBracePosition(string $spec) : void
    {
        $args = match ($spec) {
            'same_line' => [
                'blankLineBefore' => false,
                'lineBreakBefore' => null,
                'spaceBefore' => true,
            ],

            'next_line' => [
                'blankLineBefore' => false,
                'lineBreakBefore' => true,
                'spaceBefore' => null,
            ],
        };

        foreach ([
            Token\TClassOpeningBrace::class,
            Token\TClasslikeOpeningBrace::class,
            Token\TInterfaceOpeningBrace::class,
            Token\TEnumOpeningBrace::class,
            Token\TTraitOpeningBrace::class,
            Token\TNamespaceOpeningBrace::class,
        ] as $class) {
            $this->styles[$class] = array_merge($this->styles[$class], $args);
        }
    }

    protected function setConcatenationSpacing(bool $spec) : void
    {
        $args = match ($spec) {
            false => ['spaceBefore' => false, 'spaceAfter' => false],
            true => ['spaceBefore' => null, 'spaceAfter' => null],
        };

        $class = Token\TDot::class;
        $this->styles[$class] ??= [];
        $this->styles[$class] = array_merge($this->styles[$class], $args);
    }

    /**
     * @param 'next_line'|'same_line' $spec
     */
    protected function setControlBracePosition(string $spec) : void
    {
        $args = match ($spec) {
            'next_line' => ['blankLineBefore' => false, 'lineBreakBefore' => true],
            'same_line' => ['blankLineBefore' => false, 'lineBreakBefore' => null],
        };

        foreach ([
            Token\TIfOpeningBrace::class,
            Token\TElseOpeningBrace::class,
            Token\TElseifOpeningBrace::class,
            Token\TForOpeningBrace::class,
            Token\TForeachOpeningBrace::class,
            Token\TDoOpeningBrace::class,
            Token\TCatchOpeningBrace::class,
            Token\TFinallyOpeningBrace::class,
            Token\TMatchOpeningBrace::class,
            Token\TSwitchOpeningBrace::class,
            Token\TWhileOpeningBrace::class,
            Token\TAnonymousClassOpeningBrace::class,
            Token\TAnonymousFunctionOpeningBrace::class,
            Token\TTryOpeningBrace::class,
        ] as $class) {
            $this->styles[$class] = array_merge($this->styles[$class], $args);
        }

        $args = match ($spec) {
            'next_line' => ['spaceAfter' => null, 'lineBreakAfter' => true],
            'same_line' => ['spaceAfter' => true, 'lineBreakAfter' => null],
        };

        foreach ([
            Token\TCatchContinuationBrace::class,
            Token\TDoContinuationBrace::class,
            Token\TElseifContinuationBrace::class,
            Token\TIfContinuationBrace::class,
            Token\TTryContinuationBrace::class,
        ] as $class) {
            $this->styles[$class] = array_merge($this->styles[$class], $args);
        }
    }

    /**
     * @param 'next_line'|'same_line' $spec
     */
    protected function setFunctionBracePosition(string $spec) : void
    {
        $args = match ($spec) {
            'same_line' => [
                'blankLineBefore' => false,
                'lineBreakBefore' => null,
                'spaceBefore' => true,
            ],

            'next_line' => [
                'blankLineBefore' => false,
                'lineBreakBefore' => true,
                'spaceBefore' => null,
            ],
        };

        $class = Token\TFunctionOpeningBrace::class;
        $this->styles[$class] = array_merge($this->styles[$class], $args);
    }

    /**
     * @param 'lower'|'upper' $spec
     */
    protected function setKeywordCase(string $spec) : void
    {
        $args = match ($spec) {
            'upper' => ['case' => 'strtoupper'],
            'lower' => ['case' => 'strtolower'],
        };

        foreach ([
            Token\TArray::class,
            Token\TArrayConstruct::class,
            Token\TFalse::class,
            Token\TNull::class,
            Token\TTrue::class,
        ] as $class) {
            $this->styles[$class] = array_merge($this->styles[$class], $args);
        }
    }

    protected function setReturnTypeColonSpacing(bool $spec) : void
    {
        $args = match ($spec) {
            false => ['spaceBefore' => false],
            true => ['spaceBefore' => true],
        };

        $class = Token\TReturnColon::class;
        $this->styles[$class] = array_merge($this->styles[$class], $args);
    }

    protected function setBlankLineAfterBlock(bool $spec) : void
    {
        $args = match ($spec) {
            false => ['blankLineAfter' => null, 'lineBreakAfter' => true],
            true => ['blankLineAfter' => true, 'lineBreakAfter' => null],
        };

        foreach ([
            Token\TAbstractMagicMethodEndSemicolon::class,
            Token\TAbstractMethodEndSemicolon::class,
            Token\TCatchClosingBrace::class,
            Token\TClassClosingBrace::class,
            Token\TClasslikeClosingBrace::class,
            Token\TCommentHashedBlankLine::class,
            Token\TCommentSlashedBlankLine::class,
            Token\TCommentStarredBlankLine::class,
            Token\TConstEndSemicolon::class,
            Token\TDeclareEndSemicolon::class,
            Token\TDocCommentBlankLine::class,
            Token\TDoWhileEndSemicolon::class,
            Token\TElseClosingBrace::class,
            Token\TElseifClosingBrace::class,
            Token\TEnumCaseEndSemicolon::class,
            Token\TEnumClosingBrace::class,
            Token\TFinallyClosingBrace::class,
            Token\TForClosingBrace::class,
            Token\TForEndSemicolon::class,
            Token\TForeachClosingBrace::class,
            Token\TForeachEndSemicolon::class,
            Token\TFunctionClosingBrace::class,
            Token\TMagicMethodClosingBrace::class,
            Token\TIfClosingBrace::class,
            Token\TInterfaceClosingBrace::class,
            Token\TNamespaceEndSemicolon::class,
            Token\TPropertyEndSemicolon::class,
            Token\TPropertyHooksClosingBrace::class,
            Token\TSwitchAfterCaseClosingBrace::class,
            Token\TSwitchClosingBrace::class,
            Token\TTraitClosingBrace::class,
            Token\TUseTraitClosingBrace::class,
            Token\TUseTraitEndSemicolon::class,
            Token\TWhileClosingBrace::class,
        ] as $class) {
            $this->styles[$class] = array_merge($this->styles[$class], $args);
        }
    }
}
