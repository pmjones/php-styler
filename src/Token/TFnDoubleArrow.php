<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TFnDoubleArrow extends AToken implements ASplittableOperator, AFnNesting
{
    public const END_SEMICOLON = TFnEndSemicolon::class;

    public static function parse(Parser $parser, PhpToken $source) : void
    {
        $parser->addNesting($source, self::class);
    }

    public function splitBefore(Parser $parser) : ?TSplit
    {
        $nesting = $parser->listNesting();
        array_pop($nesting);

        while ($nesting !== [] && is_a(end($nesting), AFnNesting::class, true)) {
            array_splice($nesting, -2);
        }

        if ($nesting !== [] && is_a(end($nesting), ATernaryNesting::class, true)) {
            return new TSplitTernaryFnDoubleArrow(AToken::SYNTHETIC, '');
        }

        return new TSplitFnDoubleArrow(AToken::SYNTHETIC, '');
    }
}
