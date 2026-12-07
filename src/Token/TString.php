<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

/**
 * Token: T_STRING
 *
 * Syntax: parent, self, etc.
 *
 * Reference: identifiers, e.g. keywords like `parent` and `self`, function names,
 * class names and more are matched. See also T_CONSTANT_ENCAPSED_STRING.
 */
class TString extends AToken implements AType
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        $text = strtolower($source->text);
        $prev = $parser->getPrevParsed();
        $isName = self::isMemberName($parser, $prev);

        if (
            $prev instanceof TGoto
            || (
                $parser->source->peek()?->is(':')
                && self::startsStatementAfter($prev)
            )
        ) {
            $parser->add($source, TGotoLabel::class);
            return;
        }

        if ($text === 'string' && ! $isName) {
            $parser->add($source, static::class);
            return;
        }

        $parseClass = $isName ? null : match ($text) {
            'true' => TTrue::class,
            'false' => TFalse::class,
            'null' => TNull::class,
            'parent' => TParent::class,
            'self' => TSelf::class,
            'int' => TInt::class,
            'float' => TFloat::class,
            'bool' => TBool::class,
            'void' => TVoid::class,
            'never' => TNever::class,
            'mixed' => TMixed::class,
            'iterable' => TIterable::class,
            'object' => TObject::class,
            default => null,
        };

        if (
            $prev instanceof ATypeOpener
            || $prev instanceof ATypeContinuation
            || $prev instanceof AModifier
        ) {
            $parseClass ??= match ($text) {
                'integer' => TInt::class,
                'double', 'real' => TFloat::class,
                'boolean' => TBool::class,
                default => null,
            };
        }

        if ($parseClass) {
            $parser->parse($source, $parseClass);
            return;
        }

        $classlikeName = match (true) {
            $prev instanceof TClass => TClassName::class,
            $prev instanceof TInterface => TInterfaceName::class,
            $prev instanceof TTrait => TTraitName::class,
            $prev instanceof TEnum => TEnumName::class,
            default => null,
        };

        if ($classlikeName !== null) {
            $parser->add($source, $classlikeName);
            return;
        }

        if (
            $prev instanceof ATypeOpener
            || $prev instanceof ATypeContinuation
            || $prev instanceof TUse
            || $prev instanceof TNamespace
            || $prev instanceof AnAttribute
            || $prev instanceof TUseTrait
            || $prev instanceof TExtends
            || $prev instanceof TImplements
            || $prev instanceof TNew
            || $prev instanceof TInstanceof
            || $prev instanceof TInsteadof
            || $prev instanceof TImplementsComma
            || $prev instanceof TExtendsComma
            || $prev instanceof TUseTraitComma
            || $prev instanceof TInsteadofComma
        ) {
            $parser->add($source, TUnqualifiedName::class);
            return;
        }

        if ($prev instanceof TConst) {
            $next = $parser->source->peek();

            if (
                $next?->is('|')
                || $next?->is('&')
                || $next?->is(T_STRING)
                || $next?->is(T_NAME_QUALIFIED)
                || $next?->is(T_NAME_FULLY_QUALIFIED)
                || $next?->is(T_NAME_RELATIVE)
            ) {
                $parser->add($source, TUnqualifiedName::class);
                return;
            }
        }

        if ($prev instanceof TFunction || $prev instanceof TReference) {
            $class = TFunctionName::class;

            if ($parser->atNesting(TMagicMethod::class)) {
                $class = TMagicMethodName::class;
            }

            $parser->add($source, $class);
            return;
        }

        if ($prev instanceof TUseAs) {
            $parser->add($source, TUseAlias::class);
            return;
        }

        $nestingAddClass = match ($parser->getNesting()) {
            TUseFunction::class => TFunctionName::class,
            TUseConst::class => TConstName::class,
            TDeclareDirectivesOpeningParen::class => TDeclareDirective::class,
            default => null,
        };

        if ($nestingAddClass) {
            $parser->add($source, $nestingAddClass);
            return;
        }

        if ($parser->atNesting(TPropertyHooksAbstractOpeningBrace::class)) {
            $hookClass = match ($text) {
                'get' => TPropertyHookGetAbstract::class,
                'set' => TPropertyHookSetAbstract::class,
                // @codeCoverageIgnoreStart
                default => null,
                // @codeCoverageIgnoreEnd
            };

            if ($hookClass) {
                $parser->parse($source, $hookClass);
                return;
            }
        }

        if ($parser->atNesting(TPropertyHooksOpeningBrace::class)) {
            $hookClass = match ($text) {
                'get' => TPropertyHookGet::class,
                'set' => TPropertyHookSet::class,
                // @codeCoverageIgnoreStart
                default => null,
                // @codeCoverageIgnoreEnd
            };

            if ($hookClass) {
                $parser->parse($source, $hookClass);
                return;
            }
        }

        $prevAddClass = match (true) {
            $prev instanceof TConst => TConstantName::class,
            $prev instanceof TConstComma => TConstantName::class,
            $prev instanceof TEnumCase => TEnumCaseName::class,
            $prev instanceof TUseTraitAs => TTraitAlias::class,
            default => null,
        };

        if ($prevAddClass) {
            $parser->add($source, $prevAddClass);
            return;
        }

        if ($prev instanceof TUseComma || $prev instanceof TUseOpeningBrace) {
            $parser->add($source, TUnqualifiedName::class);
            return;
        }

        if ($parser->source->peek()?->is(T_DOUBLE_COLON)) {
            $parser->add($source, TUnqualifiedName::class);
            return;
        }

        if (
            $parser->source->peek()?->is(':')
            && $parser->atNesting(AnArgsOpener::class)
        ) {
            $parser->add($source, TNamedArgName::class);
            return;
        }

        if ($parser->source->peek()?->is('(')) {
            if ($prev?->is([T_OBJECT_OPERATOR, T_NULLSAFE_OBJECT_OPERATOR])) {
                if ($prev instanceof AnObjectOperator) {
                    $parser->replaceLastSplit(
                        new TSplitMethodCall(AToken::SYNTHETIC, ''),
                    );
                }

                $parser->add($source, TMethodCallName::class);
            } elseif ($prev?->is(T_DOUBLE_COLON)) {
                $parser->add($source, TStaticMethodCallName::class);
            } else {
                $parser->add($source, TFunctionCallName::class);
            }

            return;
        }

        if ($prev?->is([T_OBJECT_OPERATOR, T_NULLSAFE_OBJECT_OPERATOR])) {
            if ($parser->inEncapsedString()) {
                $parser->add($source, TEncapsedPropertyAccessName::class);
            } else {
                $parser->add($source, TPropertyAccessName::class);
            }

            return;
        }

        if ($prev?->is(T_DOUBLE_COLON)) {
            $parser->add($source, TStaticMemberName::class);
            return;
        }

        $parser->add($source, TUnknownString::class);
    }

    private static function isMemberName(Parser $parser, ?AToken $prev) : bool
    {
        $next = $parser->source->peek();

        return match (true) {
            $prev instanceof AnObjectOperator => true,
            $prev instanceof TMemberDoubleColon => true,
            $prev instanceof TUseTraitDoubleColon => true,
            $prev instanceof TFunction => true,
            $prev instanceof TReference => true,
            $prev instanceof TEnumCase => true,
            $next?->is('(') === true => ! $prev instanceof TNew,
            $prev instanceof TConst => (bool) $next?->is('='),
            $prev instanceof TConstComma => (bool) $next?->is('='),
            $prev instanceof AnArgsOpener => (bool) $next?->is(':'),
            $prev instanceof TArgsComma => (bool) $next?->is(':'),
            default => false,
        };
    }

    private static function startsStatementAfter(?AToken $prev) : bool
    {
        return $prev === null
            || $prev->endsStatement()
            || $prev instanceof AnOpeningStructure
            || $prev instanceof TGotoLabelColon;
    }
}
