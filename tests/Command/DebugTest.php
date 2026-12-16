<?php
declare(strict_types=1);

namespace PhpStyler\Command;

use PhpStyler\Exception;

class DebugTest extends CommandTestCase
{
    public function testReturnsZeroForValidSource() : void
    {
        $configFile = $this->writeConfig($this->tmpDir);
        $source = $this->writeSource('ok.php', "<?php echo 1;\n");

        $cmd = new Debug();
        $options = new DebugOptions(configFile: $configFile);

        ob_start();
        $exit = $cmd($options, $source);
        $out = (string) ob_get_clean();

        $this->assertSame(0, $exit);
        $this->assertStringContainsString('No styling errors', $out);
    }

    public function testReturnsOneForInvalidSource() : void
    {
        $configFile = $this->writeConfig($this->tmpDir);
        $source = $this->writeSource('bad.php', "<?php : echo 1;");

        $cmd = new Debug();
        $options = new DebugOptions(configFile: $configFile);

        ob_start();
        $exit = $cmd($options, $source);
        $out = (string) ob_get_clean();

        $this->assertSame(1, $exit);
        $this->assertStringContainsString('Styling error', $out);
        $this->assertStringContainsString('cannot parse this code', $out);
    }

    public function testRendersSourceContextAroundError() : void
    {
        $configFile = $this->writeConfig($this->tmpDir);
        $contents = "<?php\necho 1;\n:\necho 2;\n";
        $source = $this->writeSource('context.php', $contents);

        $cmd = new Debug();
        $options = new DebugOptions(configFile: $configFile);

        ob_start();
        $exit = $cmd($options, $source);
        $out = (string) ob_get_clean();

        $this->assertSame(1, $exit);
        $this->assertStringContainsString('  3 > :' . PHP_EOL, $out);
        $this->assertStringNotContainsString('Current token:', $out);
    }

    public function testRendersParserDiagnostics() : void
    {
        $cmd = new Debug();

        $e = new Exception(
            'Unknown kind of colon',
            debug: [
                'line' => 3,
                'pos' => 14,
                'currentTokenText' => ':',
                'currentTokenName' => ':',
                'recentSourceText' => "echo 1;\n",
                'upcomingSourceText' => "\necho 2;",
            ],
        );

        $method = new \ReflectionMethod($cmd, 'renderError');

        ob_start();
        $method->invoke($cmd, '/some/file.php', "<?php\necho 1;\n:\necho 2;\n", $e);
        $out = (string) ob_get_clean();

        $this->assertStringContainsString('  3 > :' . PHP_EOL, $out);
        $this->assertStringContainsString('Current token:' . PHP_EOL . '    ":" (:)', $out);
        $this->assertStringContainsString('Source text before error:', $out);
        $this->assertStringContainsString('Source text after error:', $out);
    }

    public function testRenderErrorWithEmptyDebugReturnsEarly() : void
    {
        $cmd = new Debug();
        $e = new \RuntimeException('plain runtime error');
        $method = new \ReflectionMethod($cmd, 'renderError');

        ob_start();
        $method->invoke($cmd, '/some/file.php', "<?php\necho 1;\n", $e);
        $out = (string) ob_get_clean();

        $this->assertStringContainsString('plain runtime error', $out);
        $this->assertStringNotContainsString('Current token:', $out);
        $this->assertStringNotContainsString('Source text', $out);
    }
}
