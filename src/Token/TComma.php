<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Exception;
use PhpStyler\Parser;
use PhpToken;

class TComma extends AToken
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        $parser->popTernaryNesting();

        $parseClass = match ($parser->getNesting()) {
            TParamsOpeningParen::class,
            TPropertyHookSetOpeningParen::class => TParamsComma::class,

            TArgsOpeningParen::class,
            TAnonymousClassArgsOpeningParen::class => TArgsComma::class,

            TArrayConstructOpeningParen::class,
            TArrayOpeningBracket::class => TArrayComma::class,

            TForOpeningParen::class => TForComma::class,
            TUseVariablesOpeningParen::class => TUseVariablesComma::class,
            TDeclareDirectivesOpeningParen::class => TDeclareDirectivesComma::class,
            TUse::class, TUseFunction::class, TUseConst::class => TUseComma::class,

            TUseOpeningBrace::class,
            TUseFunctionOpeningBrace::class,
            TUseConstOpeningBrace::class => TUseGroupComma::class,

            TConst::class => TConstComma::class,
            TUseTrait::class => TUseTraitComma::class,
            TUseTraitOpeningBrace::class => TInsteadofComma::class,
            TGlobal::class => TGlobalComma::class,
            TStaticVar::class => TStaticComma::class,

            TAnonymousClassOpeningBrace::class,
            TClassOpeningBrace::class,
            TEnumOpeningBrace::class,
            TInterfaceOpeningBrace::class,
            TTraitOpeningBrace::class => TPropertyComma::class,

            TClass::class,
            TEnum::class,
            TAnonymousClass::class => TImplementsComma::class,

            TInterface::class => TExtendsComma::class,
            TAttribute::class, TInlineAttribute::class => TAttributeComma::class,
            TMatchDoubleArrow::class => TMatchReturnComma::class,
            TMatchOpeningBrace::class => TMatchArmComma::class,

            TEcho::class,
            TPhpEchoOpeningTag::class,
            TPhpEchoOpeningTagContinuation::class => TEchoComma::class,

            default => null,
        };

        if ($parseClass) {
            $parser->parse($source, $parseClass);
            return;
        }

        $message = "Unknown kind of comma"
            . " on line {$source->line}"
            . " at position {$source->pos}";

        throw Exception::fromParser($message, $parser, $source);
    }
}
