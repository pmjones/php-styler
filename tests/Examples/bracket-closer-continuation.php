<?php
function isUnterminatedComment(Token $token) : bool
{
    return $token->is([
        \T_COMMENT,
        \T_DOC_COMMENT,
    ])
        && substr($token->text, 0, 2) === '/*'
        && substr($token->text, -2) !== '*/'
        && $open;
}
