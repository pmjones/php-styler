<?php
declare(strict_types=1);

namespace PhpStyler;

use PhpStyler\Format\AFormat;
use PhpStyler\Format\PlainFormat;
use PhpStyler\Rule\LineRule\ALineRule;
use PhpStyler\Rule\TokenRule\ATokenRule;
use PhpStyler\Token\AToken;
use PhpStyler\Token\TInlineHtml;
use PhpStyler\Token\TPhpClosingTag;

class Styler
{
    private Linter $linter;

    private Parser $parser;

    private Assembler $assembler;

    private Splitter $splitter;

    /**
     * @var ATokenRule[]
     */
    private array $tokenRules = [];

    /**
     * @var ALineRule[]
     */
    private array $lineRules = [];

    public function __construct(private AFormat $format = new PlainFormat())
    {
        $lineFactory = new LineFactory(
            $format->lineLen,
            $format->indentLen,
            $format->indentTab,
        );

        $this->linter = new Linter();
        $this->parser = new Parser($format);
        $this->assembler = new Assembler($lineFactory);
        $this->splitter = new Splitter($lineFactory, $format->annotationScopes);

        foreach ($format->rules as $class => $args) {
            $rule = new $class(...$args);

            if ($rule instanceof ATokenRule) {
                $this->tokenRules[] = $rule;
            }

            if ($rule instanceof ALineRule) {
                $this->lineRules[] = $rule;
            }
        }
    }

    public function __invoke(string $code) : string
    {
        ($this->linter)($code);
        $tokens = $this->parse($code);
        $tokens = $this->applyTokenRules($tokens);
        $lines = $this->assemble($tokens);
        $lines = $this->split($lines);
        $lines = $this->applyLineRules($lines);
        return $this->render($lines);
    }

    /**
     * @param Line[] $lines
     */
    public function render(array $lines) : string
    {
        $rendered = [];

        foreach ($lines as $line) {
            $rendered[] = $line->render();
        }

        $output = implode($this->format->eol, $rendered);
        $last = end($lines) ?: null;
        $token = $last?->lastContentToken();

        if (
            $token instanceof TInlineHtml
            || (
                $token instanceof TPhpClosingTag
                && str_ends_with($token->text, "\n")
            )
        ) {
            return $output;
        }

        return $output . $this->format->eol;
    }

    /**
     * @return AToken[]
     */
    public function parse(string $code) : array
    {
        return ($this->parser)($code);
    }

    /**
     * @param AToken[] $tokens
     * @return AToken[]
     */
    private function applyTokenRules(array $tokens) : array
    {
        foreach ($this->tokenRules as $rule) {
            $tokens = $rule->apply($tokens);
        }

        return $tokens;
    }

    /**
     * @param AToken[] $tokens
     * @return Line[]
     */
    public function assemble(array $tokens) : array
    {
        return $this->assembler->assemble($tokens);
    }

    /**
     * @param Line[] $lines
     * @return Line[]
     */
    public function split(array $lines) : array
    {
        return $this->splitter->split($lines);
    }

    /**
     * @param Line[] $lines
     * @return Line[]
     */
    private function applyLineRules(array $lines) : array
    {
        foreach ($this->lineRules as $rule) {
            $lines = $rule->apply($lines);
        }

        return $lines;
    }
}
