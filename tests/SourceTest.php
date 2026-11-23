<?php
declare(strict_types=1);

namespace PhpStyler;

use PHPUnit\Framework\TestCase;

class SourceTest extends TestCase
{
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
