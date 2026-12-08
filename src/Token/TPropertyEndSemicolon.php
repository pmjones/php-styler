<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Parser;
use PhpToken;

class TPropertyEndSemicolon extends AMemberClosing implements AStatementEnd
{
    public static function close(Parser $parser, PhpToken $source) : void
    {
    }

    public function memberType() : string
    {
        return AMemberClosing::PROPERTY;
    }
}
