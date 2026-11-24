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

        return new self($text, $tags);
    }

    /**
     * @param list<DocblockTag> $tags
     */
    public function __construct(
        public readonly string $text,
        public readonly array $tags,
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
     * Whether a tool reads this comment, at the end of a line of code, as a
     * directive for that line.
     */
    public function coversOwnLine() : bool
    {
        return $this->hasTag('phpstan-ignore')
            || $this->hasTag('phpstan-ignore-line')
            || $this->hasTag('codeCoverageIgnore')
            || $this->hasTag('codingStandardsIgnoreLine')
            || $this->isPhpcsIgnore();
    }

    /**
     * Whether a tool reads this comment, on a line of its own, as a directive
     * for the line after it.
     */
    public function coversNextLine() : bool
    {
        return $this->hasTag('phpstan-ignore')
            || $this->hasTag('phpstan-ignore-next-line')
            || $this->hasTag('codingStandardsIgnoreLine')
            || $this->isPhpcsIgnore();
    }

    private function isPhpcsIgnore() : bool
    {
        return preg_match('/^phpcs:ignore(\s|$)/', $this->text) === 1;
    }
}
