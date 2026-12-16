<?php
declare(strict_types=1);

namespace PhpStyler;

use PhpStyler\Format\DeclarationFormat;
use PHPUnit\Framework\TestCase;

/**
 * Exercises the parser's invariant checks with syntactically invalid PHP.
 *
 * The styler refuses code that PHP cannot parse before parsing it (see
 * Linter), so these tests call the parser directly. The checks stay as a
 * net for parser bugs: they pin the "we fail loud with a diagnosable
 * error" contract.
 */
class ParserResilienceTest extends TestCase
{
    public function testSwitchWithoutBraceThrowsDiagnosably() : void
    {
        $parser = new Parser(new DeclarationFormat());

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Unknown kind of opening braceless');

        $parser("<?php\nswitch (\$x) echo 1;\n");
    }

    public function testMatchWithoutBraceThrowsDiagnosably() : void
    {
        $parser = new Parser(new DeclarationFormat());

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Unknown kind of opening braceless');

        $parser("<?php\n\$y = match (\$x) 1;\n");
    }

    public function testUnmatchedClosingBraceThrowsDiagnosably() : void
    {
        $parser = new Parser(new DeclarationFormat());

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Unknown kind of closing brace');

        $parser("<?php\nfoo();\n}\n");
    }

    public function testCommaInUnknownNestingThrowsDiagnosably() : void
    {
        $parser = new Parser(new DeclarationFormat());

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Unknown kind of comma');

        $parser("<?php\n\$a[1, 2];\n");
    }
}
