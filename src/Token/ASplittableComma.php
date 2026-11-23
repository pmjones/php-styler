<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Line;
use PhpStyler\Parser;

abstract class ASplittableComma extends AToken implements ASplittable
{
    /** @var class-string<TSplit> */
    protected const SPLIT_CLASS = TSplitComma::class;

    /**
     * The closer of the list this comma trails, if it is a trailing comma;
     * it renders only on a line without that closer.
     */
    public ?AToken $listCloser = null;

    public function render(Line $line) : string
    {
        if (
            $this->listCloser !== null
            && $line->findTokenIndex($this->listCloser) !== null
        ) {
            return '';
        }

        return $this->text;
    }

    public function width(Line $line) : int
    {
        return strlen($this->render($line));
    }

    public function splitAfter(Parser $parser) : ?TSplit
    {
        return $this->newSplit();
    }

    public function newSplit() : TSplit
    {
        /** @var TSplit */
        return new (static::SPLIT_CLASS)(AToken::SYNTHETIC, '');
    }
}
