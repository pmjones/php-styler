<?php
declare(strict_types=1);

namespace PhpStyler;

class Docblock
{
    public static function parse(string $comment) : self
    {
        $comment = trim($comment);

        if (str_starts_with($comment, '/**')) {
            $body = substr($comment, 3);
            $body = preg_replace('/\*\/\s*$/', '', $body);
        } elseif (str_starts_with($comment, '/*')) {
            $body = substr($comment, 2);
            $body = preg_replace('/\*\/\s*$/', '', $body);
        } elseif (str_starts_with($comment, '//')) {
            $body = substr($comment, 2);
        } elseif (str_starts_with($comment, '#')) {
            $body = substr($comment, 1);
        } else {
            $body = $comment;
        }

        /** @var string $body */
        $lines = explode("\n", $body);

        foreach ($lines as &$line) {
            $line = preg_replace('/^\s*\*?\s?/', '', $line);
        }

        unset($line);

        /** @var list<string> $lines */
        $textLines = [];
        $tagLines = [];
        $inTags = false;

        foreach ($lines as $line) {
            if (! $inTags && preg_match('/^@[\w-]+/', $line)) {
                $inTags = true;
            }

            if ($inTags) {
                $tagLines[] = $line;
            } else {
                $textLines[] = $line;
            }
        }

        $text = trim(implode("\n", $textLines));
        $tags = DocblockTag::parseAll($comment);

        return new self($text, $tags, $lines);
    }

    /**
     * @param list<DocblockTag> $tags
     * @param list<string> $lines
     */
    public function __construct(
        public readonly string $text,
        public readonly array $tags,
        public readonly array $lines = [],
    ) {
    }

    public function hasTag(string $name) : bool
    {
        foreach ($this->tags as $tag) {
            if ($tag->name === $name) {
                return true;
            }
        }

        return false;
    }

    /**
     * Whether this comment, at the end of a line of code, holds an annotation
     * scoped to that line.
     *
     * @param array<string, list<string>> $annotationScopes
     */
    public function coversSameLine(array $annotationScopes) : bool
    {
        return $this->hasAnnotation($annotationScopes, 'same_line');
    }

    /**
     * Whether this comment, on a line of its own, holds an annotation scoped
     * to the line after it.
     *
     * @param array<string, list<string>> $annotationScopes
     */
    public function coversNextLine(array $annotationScopes) : bool
    {
        return $this->hasAnnotation($annotationScopes, 'next_line');
    }

    /**
     * @param array<string, list<string>> $annotationScopes
     */
    private function hasAnnotation(array $annotationScopes, string $scope) : bool
    {
        $lines = implode("\n", $this->lines);

        foreach ($annotationScopes as $annotation => $scopes) {
            $pattern = '/^' . preg_quote($annotation, '/') . '(?![\w-])/m';

            if (
                in_array($scope, $scopes, true)
                && preg_match($pattern, $lines) === 1
            ) {
                return true;
            }
        }

        return false;
    }
}
