<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

abstract class AnObjectOperator extends AToken implements
    AMemberOperator,
    ASplittableFluent
{
    /** @var class-string<AToken> */
    protected const ENCAPSED_CLASS = AToken::class;

    public static function parse(Parser $parser, PhpToken $source) : void
    {
        $class = $parser->inEncapsedString()
            ? static::ENCAPSED_CLASS
            : static::class;

        $parser->add($source, $class);
        $parser->source->reclassifyNextAsName();
    }

    public function splitBefore(Parser $parser) : ?TSplit
    {
        $split = new TSplitPropertyAccess(AToken::SYNTHETIC, '');

        $position = $parser->getPrevParsed() instanceof TVariable ? 0 : 1;

        [$split->chainIndex, $split->chainPosition] = $parser->followsChainLink()
            ? $parser->continueFluentChain()
            : $parser->startFluentChain($position);

        return $split;
    }
}
