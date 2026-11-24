<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TDynamicMemberClosingBrace extends AToken implements AnExpressionClosingBrace
{
    public static function parse(Parser $parser, PhpToken $source) : void
    {
        $closer = $parser->closeNesting(
            $source,
            self::class,
            TDynamicMemberOpeningBrace::class,
        );

        $opener = $closer->openingToken;

        if (
            $opener instanceof TDynamicMemberOpeningBrace
            && $opener->memberSplit !== null
            && $parser->source->peek()?->is('(')
            && ! $parser->inEncapsedString()
        ) {
            $parser->replaceSplit(
                $opener->memberSplit,
                $opener->memberSplit instanceof TSplitStaticMember
                    ? new TSplitStaticMethodCall(AToken::SYNTHETIC, '')
                    : new TSplitMethodCall(AToken::SYNTHETIC, ''),
            );
        }
    }
}
