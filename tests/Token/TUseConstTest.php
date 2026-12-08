<?php
declare(strict_types=1);

namespace PhpStyler\Token;

class TUseConstTest extends TTestCase
{
    /**
     * @inheritdoc
     */
    public static function provide() : array
    {
        /** @php-styler-expansive */
        return [
            'global' => [
                <<<'CODE'
                <?php
                use const FOO;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TUse::class,
                    TUseConst::class,
                    TConstName::class,
                    TUseEndSemicolon::class,
                ],
            ],
            'namespaced' => [
                <<<'CODE'
                <?php
                use const Foo\BAR;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TUse::class,
                    TUseConst::class,
                    TQualifiedName::class,
                    TUseEndSemicolon::class,
                ],
            ],
            'string-as' => [
                <<<'CODE'
                <?php
                use const FOO as BAR;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TUse::class,
                    TUseConst::class,
                    TConstName::class,
                    TUseAs::class,
                    TUseAlias::class,
                    TUseEndSemicolon::class,
                ],
            ],
            'namespaced-as' => [
                <<<'CODE'
                <?php
                use const Foo\BAR as BAZ;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TUse::class,
                    TUseConst::class,
                    TQualifiedName::class,
                    TUseAs::class,
                    TUseAlias::class,
                    TUseEndSemicolon::class,
                ],
            ],
            'grouped' => [
                <<<'CODE'
                <?php
                use const FOO, BAR as BAZ, DIB;
                CODE,
                [
                    TPhpOpeningTag::class,
                    TUse::class,
                    TUseConst::class,
                    TConstName::class,
                    TUseComma::class,
                    TConstName::class,
                    TUseAs::class,
                    TUseAlias::class,
                    TUseComma::class,
                    TConstName::class,
                    TUseEndSemicolon::class,
                ],
            ],
            'prefixed' => [
                <<<'CODE'
                <?php
                use const Foo\Bar\{BAZ, DIB as ZIM, GIR};
                CODE,
                [
                    TPhpOpeningTag::class,
                    TUse::class,
                    TUseConst::class,
                    TQualifiedName::class,
                    TNamespaceSeparator::class,
                    TUseConstOpeningBrace::class,
                    TConstName::class,
                    TUseGroupComma::class,
                    TConstName::class,
                    TUseAs::class,
                    TUseAlias::class,
                    TUseGroupComma::class,
                    TConstName::class,
                    TUseConstClosingBrace::class,
                    TUseEndSemicolon::class,
                ],
            ],
            'inline-in-group' => [
                <<<'CODE'
                <?php
                use Foo\{const BAR, const BAZ, Dib};
                CODE,
                [
                    TPhpOpeningTag::class,
                    TUse::class,
                    TUnqualifiedName::class,
                    TNamespaceSeparator::class,
                    TUseOpeningBrace::class,
                    TUseConst::class,
                    TConstName::class,
                    TUseGroupComma::class,
                    TUseConst::class,
                    TConstName::class,
                    TUseGroupComma::class,
                    TUnqualifiedName::class,
                    TUseClosingBrace::class,
                    TUseEndSemicolon::class,
                ],
            ],
        ];
    }
}
