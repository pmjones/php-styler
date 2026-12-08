<?php
declare(strict_types=1);

namespace PhpStyler\Rule\TokenRule;

use PhpStyler\Source;
use PhpStyler\Token\APhpClosingTag;
use PhpStyler\Token\AToken;
use PhpStyler\Token\AUseGroupCloser;
use PhpStyler\Token\AUseGroupOpener;
use PhpStyler\Token\TConstName;
use PhpStyler\Token\TFunctionName;
use PhpStyler\Token\TLineBreak;
use PhpStyler\Token\TNamespaceSeparator;
use PhpStyler\Token\TQualifiedName;
use PhpStyler\Token\TSpace;
use PhpStyler\Token\TUse;
use PhpStyler\Token\TUseAlias;
use PhpStyler\Token\TUseAs;
use PhpStyler\Token\TUseConst;
use PhpStyler\Token\TUseEndSemicolon;
use PhpStyler\Token\TUseFunction;
use PhpStyler\Token\TUseGroupComma;

/**
 * @phpstan-type Segment array{
 *     keyword: ?string,
 *     name: string,
 *     alias: ?string,
 *     leading: AToken[],
 * }
 */
class ExpandGroupedImports extends ATokenRule
{
    /**
     * @param AToken[] $tokens
     * @return AToken[]
     */
    public function apply(array $tokens) : array
    {
        $result = [];
        $count = count($tokens);

        for ($i = 0; $i < $count; $i ++) {
            $token = $tokens[$i];

            if (! ($token instanceof TUse)) {
                $result[] = $token;
                continue;
            }

            // scan forward from TUse, collecting prefix and looking for brace
            $prefixParts = [];
            $keyword = null;
            $braceIndex = null;

            for ($j = $i + 1; $j < $count; $j ++) {
                $t = $tokens[$j];

                if ($t instanceof AUseGroupOpener) {
                    $braceIndex = $j;
                    break;
                }

                if (
                    $t instanceof TUseEndSemicolon || $t instanceof APhpClosingTag
                ) {
                    break; // normal import, not grouped
                }

                if ($t instanceof TUseFunction) {
                    $keyword = TUseFunction::class;
                } elseif ($t instanceof TUseConst) {
                    $keyword = TUseConst::class;
                } elseif ($this->isNameToken($t)) {
                    $prefixParts[] = $t->text;
                } elseif ($t instanceof TNamespaceSeparator) {
                    $prefixParts[] = '\\';
                }
            }

            if ($braceIndex === null) {
                $result[] = $token;
                continue;
            }

            $prefix = rtrim(implode('', $prefixParts), '\\');

            // find closing brace and semicolon in one pass
            $closeBraceIndex = null;
            $semicolonIndex = null;
            $tagIndex = null;

            for ($j = $braceIndex + 1; $j < $count; $j ++) {
                $t = $tokens[$j];

                if ($closeBraceIndex === null && $t instanceof AUseGroupCloser) {
                    $closeBraceIndex = $j;
                    continue;
                }

                if ($closeBraceIndex !== null && ! $t->isIgnorable()) {
                    if ($t instanceof TUseEndSemicolon) {
                        $semicolonIndex = $j;
                    } elseif ($t instanceof APhpClosingTag) {
                        $tagIndex = $j;
                    }

                    break;
                }
            }

            // Resilience guard: a valid grouped `use Foo\{...};` always
            // has both a closing brace and trailing semicolon. Malformed
            // streams from upstream rules pass the original TUse through
            // unchanged. Pinned by testMalformedGroupedUse*.
            if (
                $closeBraceIndex === null
                || ($semicolonIndex === null && $tagIndex === null)
            ) {
                $result[] = $token;
                continue;
            }

            // parse segments from inside braces
            $trailing = [];
            $after = [];

            $segments = $this->parseSegments(
                $tokens,
                $braceIndex + 1,
                $closeBraceIndex,
                $trailing,
                $after,
            );

            // Resilience guard: malformed grouped imports with no
            // segments between the braces pass through unchanged.
            if ($segments === []) {
                $result[] = $token;
                continue;
            }

            // emit individual use statements
            foreach ($segments as $idx => $segment) {
                if ($idx > 0) {
                    $result[] = new TLineBreak(AToken::SYNTHETIC, '');
                }

                foreach ($segment['leading'] as $comment) {
                    $result[] = $comment;
                    $result[] = new TLineBreak(AToken::SYNTHETIC, '');
                }

                $result[] = new TUse(T_USE, 'use');
                $result[] = new TSpace(AToken::SYNTHETIC, ' ');

                $effectiveKeyword = $segment['keyword'] ?? $keyword;

                if ($effectiveKeyword === TUseFunction::class) {
                    $result[] = new TUseFunction(T_FUNCTION, 'function');
                    $result[] = new TSpace(AToken::SYNTHETIC, ' ');
                } elseif ($effectiveKeyword === TUseConst::class) {
                    $result[] = new TUseConst(T_CONST, 'const');
                    $result[] = new TSpace(AToken::SYNTHETIC, ' ');
                }

                $result[] = new TQualifiedName(
                    T_NAME_QUALIFIED,
                    $prefix . '\\' . $segment['name'],
                );

                if ($segment['alias'] !== null) {
                    $result[] = new TSpace(AToken::SYNTHETIC, ' ');
                    $result[] = new TUseAs(T_AS, 'as');
                    $result[] = new TSpace(AToken::SYNTHETIC, ' ');
                    $result[] = new TUseAlias(T_STRING, $segment['alias']);
                }

                if ($tagIndex === null || $idx < count($segments) - 1) {
                    $result[] = new TUseEndSemicolon(ord(';'), ';');
                }

                foreach ($trailing[$idx] ?? [] as $comment) {
                    $class = Source::lineBreakCommentClass($comment, false);
                    $result[] = new TSpace(AToken::SYNTHETIC, ' ');
                    $result[] = new $class($comment->id, $comment->text);
                }
            }

            foreach ($after as $comment) {
                $result[] = new TLineBreak(AToken::SYNTHETIC, '');
                $result[] = $comment;
            }

            $i = $semicolonIndex ?? $closeBraceIndex;
        }

        return $result;
    }

    /**
     * Parse segments from inside the braces of a grouped import.
     *
     * @param AToken[] $tokens
     * @param array<int, AToken[]> $trailing
     * @param AToken[] $after
     * @return list<Segment>
     */
    private function parseSegments(
        array $tokens,
        int $from,
        int $to,
        array &$trailing,
        array &$after,
    ) : array
    {
        $segments = [];
        $nameParts = [];
        $alias = null;
        $keyword = null;
        $inAs = false;
        $leading = [];
        $afterName = [];
        $commaLine = null;
        $nameLine = null;

        for ($j = $from; $j < $to; $j ++) {
            $t = $tokens[$j];

            if ($t instanceof TUseGroupComma) {
                $this->flushSegment(
                    $segments,
                    $nameParts,
                    $keyword,
                    $alias,
                    [...$leading, ...$afterName],
                );

                $nameParts = [];
                $alias = null;
                $keyword = null;
                $inAs = false;
                $leading = [];
                $afterName = [];
                $commaLine = $t->line;
                continue;
            }

            if ($t->isComment()) {
                if ($nameParts === [] && $t->line === $commaLine) {
                    $trailing[count($segments) - 1][] = $t;
                } elseif ($nameParts !== [] && $t->line === $nameLine) {
                    $trailing[count($segments)][] = $t;
                } elseif ($nameParts !== []) {
                    $afterName[] = $t;
                } else {
                    $leading[] = $t;
                }

                continue;
            }

            if ($t->isIgnorable()) {
                continue;
            }

            if ($t instanceof TUseAs) {
                $inAs = true;
            } elseif ($t instanceof TUseFunction) {
                $keyword = TUseFunction::class;
            } elseif ($t instanceof TUseConst) {
                $keyword = TUseConst::class;
            } elseif (
                $inAs && ($t instanceof TUseAlias || $this->isNameToken($t))
            ) {
                $alias = $t->text;
            } elseif ($this->isNameToken($t) || $t instanceof TNamespaceSeparator) {
                $nameParts[] = $t->text;
                $nameLine = $t->line;
            }
        }

        $named = $nameParts !== [];

        $this->flushSegment(
            $segments,
            $nameParts,
            $keyword,
            $alias,
            $named ? $leading : [],
        );

        $after = $named ? $afterName : $leading;

        return $segments;
    }

    /**
     * @param list<Segment> $segments
     * @param string[] $nameParts
     * @param AToken[] $leading
     */
    private function flushSegment(
        array &$segments,
        array $nameParts,
        ?string $keyword,
        ?string $alias,
        array $leading,
    ) : void
    {
        $name = implode('', $nameParts);

        if ($name !== '') {
            $segments[] = [
                'keyword' => $keyword,
                'name' => $name,
                'alias' => $alias,
                'leading' => $leading,
            ];
        }
    }

    private function isNameToken(AToken $token) : bool
    {
        return $token->is([
            T_STRING,
            T_NAME_QUALIFIED,
            T_NAME_FULLY_QUALIFIED,
        ]) || $token instanceof TConstName || $token instanceof TFunctionName;
    }
}
