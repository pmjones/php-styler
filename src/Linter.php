<?php
declare(strict_types=1);

namespace PhpStyler;

use CompileError;
use PhpToken;

/**
 * Refuses code that the running PHP cannot parse, so that the styling
 * stages only ever see valid PHP.
 */
class Linter
{
    public function __invoke(string $code) : void
    {
        try {
            @PhpToken::tokenize($code, TOKEN_PARSE);
        } catch (CompileError $e) {
            $version = PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION;

            throw new Exception(
                message: "PHP {$version} cannot parse this code:"
                    . " {$e->getMessage()} on line {$e->getLine()}",
                previous: $e,
                debug: ['line' => $e->getLine()],
            );
        }
    }
}
