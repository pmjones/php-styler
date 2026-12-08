<?php
declare(strict_types=1);

namespace PhpStyler\Token;

/**
 * The opening brace of an import group, which holds a comma list the line
 * splitter may expand like a bracket.
 */
abstract class AUseGroupOpener extends ACommaListOpener
{
    public function commaClass() : string
    {
        return TUseGroupComma::class;
    }

    public function isOpener() : bool
    {
        return $this->closingToken !== null;
    }
}
