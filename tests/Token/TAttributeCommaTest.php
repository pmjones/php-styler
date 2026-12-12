<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Format\DeclarationFormat;
use PhpStyler\Parser;

class TAttributeCommaTest extends TTestCase
{
    /**
     * @inheritdoc
     */
    public static function provide() : array
    {
        /** @php-styler-expansive */
        return [
            'basic' => [
                <<<'CODE'
                <?php
                #[Foo, Bar]
                function baz() {}
                CODE,
                [
                    TPhpOpeningTag::class,
                    TAttribute::class,
                    TUnqualifiedName::class,
                    TAttributeClosingBracket::class,
                    TAttribute::class,
                    TUnqualifiedName::class,
                    TAttributeClosingBracket::class,
                    TFunction::class,
                    TFunctionName::class,
                    TParamsOpeningParen::class,
                    TParamsClosingParen::class,
                    TFunctionOpeningBrace::class,
                    TFunctionClosingBrace::class,
                ],
            ],
            'inline' => [
                <<<'CODE'
                <?php
                function baz(#[Foo, Bar] $qux) {}
                CODE,
                [
                    TPhpOpeningTag::class,
                    TFunction::class,
                    TFunctionName::class,
                    TParamsOpeningParen::class,
                    TInlineAttribute::class,
                    TUnqualifiedName::class,
                    TInlineAttributeClosingBracket::class,
                    TInlineAttribute::class,
                    TUnqualifiedName::class,
                    TInlineAttributeClosingBracket::class,
                    TVariable::class,
                    TParamsClosingParen::class,
                    TFunctionOpeningBrace::class,
                    TFunctionClosingBrace::class,
                ],
            ],
        ];
    }

    public function testSplitAttributesAreCode() : void
    {
        $parser = new Parser(new DeclarationFormat());
        $tokens = $parser('<?php #[Foo, Bar] function baz(#[Qux, Quux] $x) {}');

        foreach ($tokens as $token) {
            if ($token instanceof AnAttribute || $token->text === ']') {
                $this->assertFalse($token->isIgnorable(), $token->text);
            }
        }
    }
}
