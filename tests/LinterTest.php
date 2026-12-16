<?php
declare(strict_types=1);

namespace PhpStyler;

use CompileError;
use ParseError;
use PHPUnit\Framework\TestCase;

class LinterTest extends TestCase
{
    public function testValidCodePasses() : void
    {
        $this->expectNotToPerformAssertions();
        (new Linter())("<?php\nif (\$a) {\n    echo 1;\n}\n");
    }

    public function testParseErrorIsRefusedWithItsLine() : void
    {
        try {
            (new Linter())("<?php\necho 1;\nif (\$a)");
            $this->fail('Expected an exception.');
        } catch (Exception $e) {
            $version = PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION;

            $this->assertSame(
                "PHP {$version} cannot parse this code:"
                    . ' syntax error, unexpected end of file on line 3',
                $e->getMessage(),
            );

            $this->assertSame(['line' => 3], $e->debug);
            $this->assertInstanceOf(ParseError::class, $e->getPrevious());
        }
    }

    public function testCompileErrorIsRefused() : void
    {
        try {
            (new Linter())("<?php\nclass C {\n    public public \$a;\n}\n");
            $this->fail('Expected an exception.');
        } catch (Exception $e) {
            $this->assertStringContainsString(
                'Multiple access type modifiers are not allowed on line 3',
                $e->getMessage(),
            );

            $this->assertInstanceOf(CompileError::class, $e->getPrevious());
        }
    }

    public function testCompileWarningIsNotShown() : void
    {
        $displayErrors = (string) ini_set('display_errors', '1');
        $logErrors = (string) ini_set('log_errors', '0');
        ob_start();

        try {
            (new Linter())("<?php\ndeclare(encoding='UTF-8');\necho 1;\n");
        } finally {
            $output = (string) ob_get_clean();
            ini_set('display_errors', $displayErrors);
            ini_set('log_errors', $logErrors);
        }

        $this->assertSame('', $output);
    }

    public function testStylerRefusesCodeThatPhpCannotParse() : void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage('cannot parse this code');
        (new Styler())("<?php\nforeach (\$a as \$b)");
    }
}
