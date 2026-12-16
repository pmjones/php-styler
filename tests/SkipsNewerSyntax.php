<?php
declare(strict_types=1);

namespace PhpStyler;

trait SkipsNewerSyntax
{
    /**
     * Skips a case whose code needs a newer PHP than the one running the
     * tests. PHP 8.4 runs every case, so code that no PHP can parse still
     * fails there.
     */
    protected function skipIfNewerSyntax(string $code) : void
    {
        if (PHP_VERSION_ID >= 80400) {
            return;
        }

        try {
            (new Linter())($code);
        } catch (Exception $e) {
            $this->markTestSkipped($e->getMessage());
        }
    }
}
