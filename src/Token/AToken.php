<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpStyler\Line;
use PhpStyler\Parser;
use PhpStyler\Style;
use PhpToken;

abstract class AToken extends PhpToken
{
    public const SYNTHETIC = -1;

    /** @var ?class-string<self> */
    public const OPENING_BRACE = null;

    /** @var ?class-string<self> */
    public const CLOSING_BRACE = null;

    /** @var ?class-string<AToken&AStatementEnd> */
    public const END_SEMICOLON = null;

    /** @var ?int */
    public const EXPAND_PRIORITY = null;

    /**
     * Whether the code after this structure's closing brace goes on with
     * it, as an `else` goes on with an `if`.
     */
    public static function isContinuedBy(?PhpToken $next) : bool
    {
        return false;
    }

    public static function parse(Parser $parser, PhpToken $source) : void
    {
        $parser->add($source, static::class);

        if ($parser->getStyle(static::class)->spaceAfter !== false) {
            $parser->space();
        }
    }

    public static function pair(self $opener, self $closer) : void
    {
        $opener->closingToken = $closer;
        $closer->openingToken = $opener;
    }

    /**
     * @template T of self
     * @param class-string<T> $tokenClass
     * @return T
     */
    public static function new(
        PhpToken $source,
        string $tokenClass,
        Style $style,
    ) : self
    {
        /** @var T $token */
        $token = new $tokenClass(
            $source->id,
            $source->text,
            $source->line,
            $source->pos,
        );

        $token->style = $style;

        if ($style->case !== null) {
            $token->text = ($style->case)($token->text);
        }

        return $token;
    }

    public ?AToken $openingToken = null;

    public ?AToken $closingToken = null;

    public ?Style $style = null;

    /** Whether an annotation scopes the source line this token starts on. */
    public bool $pinned = false;

    /** Whether the token is inside a string, as text or interpolated code. */
    public bool $interpolated = false;

    // @codeCoverageIgnoreStart
    // __debugInfo is only invoked by var_dump / print_r during interactive
    // debugging; the production pipeline never calls it
    public function __debugInfo() : array
    {
        $vars = ['CLASS' => get_class($this), 'TOKEN' => $this->getTokenName()];
        $info = $vars + get_object_vars($this);

        $info['openingToken'] = $this->openingToken !== null
            ? get_class($this->openingToken)
            : null;

        $info['closingToken'] = $this->closingToken !== null
            ? get_class($this->closingToken)
            : null;

        return $info;
    }

    // @codeCoverageIgnoreEnd

    /** The source line this token ends on. */
    public function lastLine() : int
    {
        return $this->line + substr_count(rtrim($this->text, "\r\n"), "\n");
    }

    public function isIgnorable() : bool
    {
        return $this->id === self::SYNTHETIC || parent::isIgnorable();
    }

    public function isContent() : bool
    {
        return true;
    }

    public function expandPriority() : ?int
    {
        return static::EXPAND_PRIORITY;
    }

    public function splObjectId() : int
    {
        return spl_object_id($this);
    }

    public function isComment() : bool
    {
        return $this instanceof ADocblock;
    }

    public function endsStatement() : bool
    {
        return $this->text === ';'
            || (
                $this->text === '}'
                && ! $this instanceof AnExpressionClosingBrace
                && ! $this instanceof AUseGroupCloser
            )
            || str_starts_with($this->text, '<?');
    }

    /**
     * @phpstan-assert-if-true AToken $this->closingToken
     */
    public function isOpener() : bool
    {
        return ($this->text === '(' || $this->text === '[')
            && $this->closingToken !== null
            && ! $this->interpolated;
    }

    public function splitBefore(Parser $parser) : ?TSplit
    {
        return null;
    }

    public function splitAfter(Parser $parser) : ?TSplit
    {
        return null;
    }

    public function wantsBlankLineAfter() : bool
    {
        return $this->style?->blankLineAfter === true;
    }

    public function render(Line $line) : string
    {
        return $this->text;
    }

    public function width(Line $line) : int
    {
        return strlen($this->text);
    }
}
