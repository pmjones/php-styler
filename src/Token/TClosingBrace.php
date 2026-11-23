<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Exception;
use PhpStyler\Parser;
use PhpToken;

class TClosingBrace extends AToken
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        $parser->popTernaryNesting();

        $curly = match ($parser->getNesting()) {
            TCurlyOpen::class => TCurlyClose::class,
            TDollarOpenCurlyBraces::class => TDollarCloseCurlyBraces::class,

            TDynamicVariableOpeningBrace::class
                => TDynamicVariableClosingBrace::class,

            TDynamicMemberOpeningBrace::class => TDynamicMemberClosingBrace::class,
            default => null,
        };

        if ($curly) {
            $parser->parse($source, $curly);
            return;
        }

        if ($parser->atNesting(TMatchDoubleArrow::class)) {
            $parser->popNesting(TMatchDoubleArrow::class);
        }

        $closesCase = false;

        if ($parser->atNesting(TCaseColon::class)) {
            $parser->popNesting(TCaseColon::class);

            $parser->popNesting(
                TCase::class,
                TDefaultCase::class,
                TCaseAfterCase::class,
                TDefaultAfterCase::class,
            );

            $closesCase = true;
        }

        $nesting = $parser->getNesting();

        // use-import braces use add() instead of parse()
        $useClass = match ($nesting) {
            TUse::class => TUseClosingBrace::class,
            TUseFunction::class => TUseFunctionClosingBrace::class,
            TUseConst::class => TUseConstClosingBrace::class,
            default => null,
        };

        if ($useClass) {
            $parser->add($source, $useClass);

            return;
        }

        if ($parser->atNesting(TPropertyHooksAbstractOpeningBrace::class)) {
            $parser->parse($source, TPropertyHooksAbstractClosingBrace::class);
            return;
        }

        if (
            $parser->atNesting(
                TPropertyHooksOpeningBrace::class,
                TParamsOpeningParen::class,
            )
        ) {
            $parser->parse($source, TPromotedPropertyHooksClosingBrace::class);
            return;
        }

        if ($parser->atNesting(TPropertyHooksOpeningBrace::class)) {
            $parser->parse($source, TPropertyHooksClosingBrace::class);
            return;
        }

        if ($parser->atNesting(TBlockOpeningBrace::class)) {
            $parser->parse($source, TBlockClosingBrace::class);
            return;
        }

        if ($parser->atNesting(AnOpeningStructure::class)) {
            $parser->popNesting($parser->getNesting());
        }

        $nesting = $parser->getNesting();

        $next = $parser->source->peek();

        $continues = match ($nesting) {
            TDo::class, TTry::class => true,
            TIf::class, TElseif::class => $next?->is([T_ELSE, T_ELSEIF]) === true,
            TCatch::class => $next?->is([T_CATCH, T_FINALLY]) === true,
            default => false,
        };

        if ($continues) {
            $parser->parse($source, TContinuationBrace::class);
            return;
        }

        // TSwitch conditional: depends on case state
        if ($nesting === TSwitch::class) {
            $braceClass = $closesCase
                ? TSwitchAfterCaseClosingBrace::class
                : TSwitchClosingBrace::class;

            $parser->parse($source, $braceClass);
            return;
        }

        // lookup from nesting token constant
        $braceClass = $parser->nestingStack->getClosingBrace();

        if ($braceClass !== null) {
            $parser->parse($source, $braceClass);
            return;
        }

        $message = "Unknown kind of closing brace"
            . " on line {$source->line}"
            . " at position {$source->pos}";

        throw Exception::fromParser($message, $parser, $source);
    }
}
