<?php
declare(strict_types=1);

namespace PhpStyler;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class SourceTest extends TestCase
{
    /** @return array<string, array{0: string, 1: bool}> */
    public static function provideHasContentAhead() : array
    {
        return [
            'nothing' => ["<?php\necho 1;", false],
            'whitespace' => ["<?php\necho 1;  \n\n", false],
            'code' => ["<?php\necho 1; echo 2;", true],
            'line-comment' => ["<?php\necho 1; // c\n", true],
            'docblock' => ["<?php\necho 1;\n/** a */\n", true],
            'closing-tag' => ["<?php\necho 1; ?>", true],
            'inline-html' => ["<?php\necho 1; ?><p>x</p>", true],
        ];
    }

    #[DataProvider('provideHasContentAhead')]
    public function testHasContentAhead(string $code, bool $expect) : void
    {
        $source = new Source($code);
        $semicolon = 0;

        while ($source->getAt($semicolon)->text !== ';') {
            $semicolon ++;
        }

        $source->setOffset($semicolon);
        $this->assertSame($expect, $source->hasContentAhead());
    }

    public function testFindUpcomingInlineCommentSkipsARewrittenComment() : void
    {
        $source = new Source("<?php\n\$x = 1; // c\n");
        $semicolon = 0;

        while ($source->getAt($semicolon)->text !== ';') {
            $semicolon ++;
        }

        $source->setOffset($semicolon);
        $comment = $source->findUpcomingInlineComment();
        $this->assertNotNull($comment);

        $source->replaceCommentAt($comment, blankLine: false);
        $this->assertNull($source->findUpcomingInlineComment());
    }
}
