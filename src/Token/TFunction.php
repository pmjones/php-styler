<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

/**
 * Token: T_FUNCTION
 *
 * Syntax: function
 *
 * Reference: https://www.php.net/manual/en/language.functions.php functions
 */
class TFunction extends AToken
{
    public const OPENING_BRACE = TFunctionOpeningBrace::class;

    public const CLOSING_BRACE = TFunctionClosingBrace::class;

    public const END_SEMICOLON = TAbstractMethodEndSemicolon::class;

    public static function parse(Parser $parser, PhpToken $source) : void
    {
        if ($parser->atNesting(AUseNesting::class)) {
            $parser->popNesting(AUseNesting::class);
            $parser->addNesting($source, TUseFunction::class);
            return;
        }

        if ($parser->atNesting(TUseOpeningBrace::class)) {
            $parser->add($source, TUseFunction::class);
            return;
        }

        $next = $parser->source->peek();

        if (
            $next?->is('(')
            || (
                $next?->is(T_AMPERSAND_NOT_FOLLOWED_BY_VAR_OR_VARARG)
                && $parser->source->peek(1)?->is('(')
            )
        ) {
            $parser->parse($source, TAnonymousFunction::class);
            return;
        }

        $parser->source->reclassifyNextAsName();

        $nestingClass = self::class;

        if ($parser->atClassBody()) {
            $next = $parser->source->peek();
            $nameText = null;

            if ($next?->is(T_STRING)) {
                $nameText = $next->text;
            } elseif ($next?->is(T_AMPERSAND_NOT_FOLLOWED_BY_VAR_OR_VARARG)) {
                $nameToken = $parser->source->peek(1);

                if ($nameToken?->is(T_STRING)) {
                    $nameText = $nameToken->text;
                }
            }

            if (
                $nameText !== null
                && in_array($nameText, TMagicMethodName::NAMES, true)
            ) {
                $nestingClass = TMagicMethod::class;
            }
        }

        $parser->addNesting($source, $nestingClass);
    }
}
