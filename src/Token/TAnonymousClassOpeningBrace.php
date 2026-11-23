<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TAnonymousClassOpeningBrace extends AnOpeningStructure implements
    AClassBodyOpening
{
    public const END_SEMICOLON = TPropertyEndSemicolon::class;
}
