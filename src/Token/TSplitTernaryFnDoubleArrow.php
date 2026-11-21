<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TSplitTernaryFnDoubleArrow extends TSplitOperator
{
    public function splitPriority() : int
    {
        return ASplittable::TERNARY_FN_ARROW;
    }
}
