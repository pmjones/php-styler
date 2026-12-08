<?php
declare(strict_types=1);

namespace PhpStyler;

use PhpStyler\Format\AFormat;
use PhpStyler\Format\PlainFormat;
use PhpStyler\Token;
use PhpStyler\Token\AToken;
use PhpToken;

class Parser
{
    public const TOKEN_CLASS = [
        '$' => Token\TDollar::class,
        '"' => Token\TDoubleQuote::class,
        '(' => Token\TOpeningParen::class,
        ')' => Token\TClosingParen::class,
        ',' => Token\TComma::class,
        '.' => Token\TDot::class,
        ':' => Token\TColon::class,
        ';' => Token\TSemicolon::class,
        '<' => Token\TSmallerThan::class,
        '=' => Token\TAssign::class,
        '>' => Token\TGreaterThan::class,
        '?' => Token\TQuestion::class,
        '[' => Token\TOpeningBracket::class,
        ']' => Token\TClosingBracket::class,
        '{' => Token\TOpeningBrace::class,
        '|' => Token\TPipe::class,
        '}' => Token\TClosingBrace::class,
        '+' => Token\TPlus::class, // addition, unary plus
        '-' => Token\TMinus::class, // subtraction, unary minus
        '*' => Token\TMultiply::class,
        '/' => Token\TDivide::class,
        '%' => Token\TModulo::class,
        '!' => Token\TNot::class,
        '~' => Token\TTilde::class,
        '^' => Token\TCaret::class,
        '@' => Token\TAt::class,
        '`' => Token\TBacktick::class,
        'T_CLASS_C' => Token\TMagicClassConstant::class,
        'T_FUNC_C' => Token\TMagicFunctionConstant::class,
        'T_METHOD_C' => Token\TMagicMethodConstant::class,
        'T_TRAIT_C' => Token\TMagicTraitConstant::class,
        'T_NS_C' => Token\TMagicNamespaceConstant::class,
        'T_DIR' => Token\TMagicDirConstant::class,
        'T_FILE' => Token\TMagicFileConstant::class,
        'T_LINE' => Token\TMagicLineConstant::class,
        'T_AMPERSAND_FOLLOWED_BY_VAR_OR_VARARG' => Token\TReference::class,
        'T_PAAMAYIM_NEKUDOTAYIM' => Token\TDoubleColon::class,
        'T_DNUMBER' => Token\TFloatLiteral::class,
        'T_LNUMBER' => Token\TIntegerLiteral::class,
        'T_SL' => Token\TShiftLeft::class,
        'T_SL_EQUAL' => Token\TShiftLeftEqual::class,
        'T_SR' => Token\TShiftRight::class,
        'T_SR_EQUAL' => Token\TShiftRightEqual::class,
        'T_INC' => Token\TIncrement::class,
        'T_DEC' => Token\TDecrement::class,
        'T_MUL_EQUAL' => Token\TMultiplyEqual::class,
        'T_DIV_EQUAL' => Token\TDivideEqual::class,
        'T_MOD_EQUAL' => Token\TModuloEqual::class,
        'T_POW' => Token\TPower::class,
        'T_POW_EQUAL' => Token\TPowerEqual::class,
        'T_PROPERTY_C' => Token\TMagicPropertyConstant::class,
        'T_CONSTANT_ENCAPSED_STRING' => Token\TStringLiteral::class,
        'T_ENCAPSED_AND_WHITESPACE' => Token\TStringFragment::class,
        'T_NUM_STRING' => Token\TStringNumericIndex::class,
        'T_NAME_FULLY_QUALIFIED' => Token\TFullyQualifiedName::class,
        'T_NAME_QUALIFIED' => Token\TQualifiedName::class,
        'T_NAME_RELATIVE' => Token\TRelativeName::class,
        'T_OPEN_TAG' => Token\TPhpOpeningTag::class,
        'T_CLOSE_TAG' => Token\TPhpClosingTag::class,
        'T_OPEN_TAG_WITH_ECHO' => Token\TPhpEchoOpeningTag::class,
        'T_START_HEREDOC' => Token\THeredocStart::class,
        'T_END_HEREDOC' => Token\THeredocEnd::class,
        'T_NS_SEPARATOR' => Token\TNamespaceSeparator::class,
    ];

    /**
     * @var array<int, int>
     */
    private const MODIFIER_PRIORITY = [
        T_ABSTRACT => 1,
        T_FINAL => 1,
        T_PUBLIC => 2,
        T_PROTECTED => 2,
        T_PRIVATE => 2,
        T_VAR => 2,
        T_PUBLIC_SET => 3,
        T_PROTECTED_SET => 3,
        T_PRIVATE_SET => 3,
        T_STATIC => 4,
        T_READONLY => 5,
    ];

    /**
     * @var array<int, int|string>
     */
    private const OPERAND_END = [
        T_CLASS_C,
        T_CONSTANT_ENCAPSED_STRING,
        T_DEC,
        T_DIR,
        T_DNUMBER,
        T_END_HEREDOC,
        T_FILE,
        T_FUNC_C,
        T_INC,
        T_LINE,
        T_LNUMBER,
        T_METHOD_C,
        T_NAME_FULLY_QUALIFIED,
        T_NAME_QUALIFIED,
        T_NAME_RELATIVE,
        T_NS_C,
        T_PROPERTY_C,
        T_STRING,
        T_STRING_VARNAME,
        T_TRAIT_C,
        T_VARIABLE,
    ];

    private AFormat $format;

    public NestingStack $nestingStack;

    /**
     * @var array<int, AToken>
     */
    private array $parsed = [];

    public Source $source;

    public ?Token\TSplit $lastSplit = null;

    private int $lastSplitIndex = -1;

    private int $fluentChainIndex = -1;

    private int $fluentChainPosition = -1;

    /** @var array<string, string> */
    private array $tokenClass = [];

    /** @var array<class-string<AToken>, Style> */
    private array $styles = [];

    public function __construct(?AFormat $format = null)
    {
        $this->format = $format ?? new PlainFormat();
    }

    /**
     * @return array<int, AToken>
     */
    public function __invoke(string $code) : array
    {
        $this->nestingStack = new NestingStack();
        $this->parsed = [];
        $this->source = new Source($code);
        $this->lastSplit = null;
        $this->lastSplitIndex = -1;
        $this->fluentChainIndex = -1;
        $this->fluentChainPosition = -1;

        for (
            $this->source->setOffset(0);
            $this->source->hasMore();
            $this->source->advance()
        ) {
            $source = $this->source->current();

            // Skip non-EOL whitespace — it produces no parsed output
            if (
                $source->id === T_WHITESPACE
                && strpbrk($source->text, "\r\n") === false
            ) {
                continue;
            }

            /** @var class-string<AToken> $tokenClass */
            $tokenClass = $this->getTokenClass($source);
            $this->parse($source, $tokenClass);
        }

        $this->removePrevWhitespace();
        $this->removeTrailingSpaces();

        return $this->parsed;
    }

    /**
     * The style for a token class: the format's styles for each class it
     * extends and then its own, the nearest taking precedence key by key.
     *
     * @param class-string<AToken> $class
     */
    public function getStyle(string $class) : Style
    {
        if (isset($this->styles[$class])) {
            return $this->styles[$class];
        }

        $args = [];

        foreach ([...array_reverse(class_parents($class)), $class] as $each) {
            $args = array_merge($args, $this->format->styles[$each] ?? []);
        }

        $style = new Style(...$args);
        $this->styles[$class] = $style;
        return $style;
    }

    private function getTokenClass(PhpToken $source) : string
    {
        if ($source instanceof AToken) {
            return get_class($source);
        }

        $name = (string) $source->getTokenName();

        if (str_starts_with($name, 'T_')) {
            $this->tokenClass[$name] ??= 'PhpStyler\\Token\\'
                . str_replace('_', '', ucwords(strtolower($name), '_'));

            return self::TOKEN_CLASS[$name] ?? $this->tokenClass[$name];
        }

        return self::TOKEN_CLASS[$source->text];
    }

    /**
     * @param class-string<AToken> $tokenClass
     */
    public function parse(PhpToken $source, string $tokenClass) : void
    {
        $this->parsesAs($tokenClass)::parse($this, $source);
    }

    /**
     * The token class that parses a token of $tokenClass in this format.
     *
     * @param class-string<AToken> $tokenClass
     * @return class-string<AToken>
     */
    public function parsesAs(string $tokenClass) : string
    {
        return $this->format->parseAs[$tokenClass] ?? $tokenClass;
    }

    /**
     * Whether the comment holds an annotation scoped to its own line.
     */
    public function coversSameLine(PhpToken $source) : bool
    {
        return Docblock::parse($source->text)
            ->coversSameLine($this->format->annotationScopes);
    }

    /**
     * @param class-string<AToken> $tokenClass
     */
    public function addMidComment(PhpToken $source, string $tokenClass) : void
    {
        $afterOpeningTag = $this->hasPrev(Token\TPhpOpeningTagInline::class)
            || $this->hasPrev(Token\TPhpOpeningTagContinuation::class);

        $this->add($source, $tokenClass);

        if ($afterOpeningTag && $this->source->hasNextEol()) {
            $this->lineBreak(false);
        }
    }

    /**
     * @template T of AToken
     * @param class-string<T> $tokenClass
     * @return T
     */
    public function add(PhpToken $source, string $tokenClass) : AToken
    {
        $style = $this->getStyle($tokenClass);
        $annotationScopes = $this->format->annotationScopes;

        $keepOnLine = $style->lineBreakBefore === true
            && is_a($tokenClass, Token\AnOpeningStructure::class, true)
            && $this->source->hasUpcomingSameLineAnnotation($annotationScopes);

        if ($keepOnLine) {
            $this->removePrevWhitespace();
            $this->space();
        } else {
            $this->applyStyleBefore($style, $source);
        }

        $token = $this->createToken($source, $tokenClass, $style);

        $splitBefore = $token->splitBefore($this);

        if ($splitBefore !== null) {
            $this->addSplit($splitBefore);
        }

        $this->emit($token);

        $splitAfter = $token->splitAfter($this);

        if ($splitAfter !== null) {
            $this->addSplit($splitAfter);
        }

        $ownLine = $token instanceof Token\AnOpeningStructure
            && $style->lineBreakBefore === true
            && ! $keepOnLine;

        $this->applyStyleAfter($style, takeComment: ! $ownLine);

        return $token;
    }

    /**
     * A styled token of $tokenClass for $source that is not added.
     *
     * @template T of AToken
     * @param class-string<T> $tokenClass
     * @return T
     */
    public function newToken(PhpToken $source, string $tokenClass) : AToken
    {
        return $this->createToken(
            $source,
            $tokenClass,
            $this->getStyle($tokenClass),
        );
    }

    /**
     * @template T of AToken
     * @param class-string<T> $tokenClass
     * @return T
     */
    private function createToken(
        PhpToken $source,
        string $tokenClass,
        Style $style,
    ) : AToken
    {
        $token = AToken::new($source, $tokenClass, $style);

        if ($token instanceof Token\AMemberClosing) {
            $token->closesStaticMember = $this->hasPrevStatic();
        }

        if ($token instanceof Token\ASplittableComma) {
            $this->nestingStack->incrementArgCount();
        }

        return $token;
    }

    private function applyStyleBefore(Style $style, PhpToken $source) : void
    {
        $this->removePrevWhitespace();
        $afterOpener = in_array($this->getPrevParsed()?->text, ['(', '['], true);

        if ($style->spaceBefore === true && ! $afterOpener) {
            $this->space();
        } elseif ($style->spaceBefore === false) {
            $this->noSpace();
        }

        if ($this->joinsSign($source)) {
            $this->space();
        }

        if ($style->blankLineBefore === true) {
            if ($source->isIgnorable() || $this->followsStatement()) {
                $this->blankLine();
            }
        } elseif ($style->lineBreakBefore === true) {
            $this->lineBreak(takeComment: false);
        }
    }

    /**
     * Whether the token would join the one before it into an increment or a
     * decrement, as `-` would after `-`, or `++` after `+`.
     */
    private function joinsSign(PhpToken $source) : bool
    {
        $sign = substr($source->text, 0, 1);

        return ($sign === '+' || $sign === '-')
            && str_ends_with((string) $this->getPrevParsed()?->text, $sign);
    }

    /**
     * Whether the next token starts a statement that follows the start of
     * the code, the end of a statement, or a goto label; not one that comes
     * first in a block, even after a comment, nor a token that goes on with
     * an expression, as `yield` and `throw` can.
     */
    public function followsStatement() : bool
    {
        $prev = $this->getPrevParsed();

        return $prev === null
            || $prev->endsStatement()
            || $prev instanceof Token\TGotoLabelColon;
    }

    /**
     * Whether the next token starts a statement: one that follows the start
     * of the code, the end of a statement, a goto label, or an opening brace
     * or colon.
     */
    public function startsStatement() : bool
    {
        return $this->followsStatement()
            || $this->getPrevParsed() instanceof Token\AnOpeningStructure;
    }

    /**
     * Whether the last token ends an operand: a variable, name, literal,
     * magic constant, postfix `++` or `--`, or an AnOperandEnd.
     */
    public function followsOperand() : bool
    {
        $prev = $this->getPrevParsed();

        return $prev instanceof Token\AnOperandEnd
            || $prev?->is(self::OPERAND_END) === true;
    }

    private function applyStyleAfter(Style $style, bool $takeComment) : void
    {
        if ($style->spaceAfter === true) {
            $this->space();
        }

        if ($style->blankLineAfter === true) {
            $this->blankLine();
        } elseif ($style->lineBreakAfter === true) {
            $this->lineBreak($takeComment);
        }
    }

    public function addSplit(Token\TSplit $split) : void
    {
        $split->depth = $this->nestingStack->getTernaryDepth();
        $this->lastSplitIndex = count($this->parsed);
        $this->emit($split);
        $this->lastSplit = $split;
    }

    /**
     * @return array{int, int}
     */
    public function startFluentChain(int $position = 0) : array
    {
        $this->fluentChainIndex ++;
        $this->fluentChainPosition = $position;

        return [$this->fluentChainIndex, $this->fluentChainPosition];
    }

    /**
     * @return array{int, int}
     */
    public function continueFluentChain() : array
    {
        $this->fluentChainPosition ++;

        return [$this->fluentChainIndex, $this->fluentChainPosition];
    }

    public function replaceLastSplit(Token\TSplit $replacement) : void
    {
        if (
            $this->lastSplitIndex >= 0
            && $this->lastSplitIndex < count($this->parsed)
            && $this->parsed[$this->lastSplitIndex] === $this->lastSplit
        ) {
            $this->replaceSplitAt(
                $this->lastSplitIndex,
                $this->lastSplit,
                $replacement,
            );
        }
    }

    public function replaceSplit(
        Token\TSplit $split,
        Token\TSplit $replacement,
    ) : void
    {
        $this->scanParsedTrail(
            function (
                AToken $token,
                int $index,
            ) use ($split, $replacement) : ?bool {
                if ($token !== $split) {
                    return null;
                }

                $this->replaceSplitAt($index, $split, $replacement);

                return true;
            },
        );
    }

    private function replaceSplitAt(
        int $index,
        Token\TSplit $split,
        Token\TSplit $replacement,
    ) : void
    {
        if (
            $split instanceof Token\TSplitFluent
            && $replacement instanceof Token\TSplitFluent
        ) {
            $replacement->chainIndex = $split->chainIndex;
            $replacement->chainPosition = $split->chainPosition;
        }

        $replacement->depth = $split->depth;
        $this->parsed[$index] = $replacement;

        if ($split === $this->lastSplit) {
            $this->lastSplit = $replacement;
        }
    }

    public function indentIncr() : void
    {
        $this->emit(new Token\TIndentIncrement(AToken::SYNTHETIC, ''));
    }

    public function indentDecr() : void
    {
        if (
            count($this->parsed) > 0
            && $this->parsed[count($this->parsed) - 1]
                instanceof Token\TIndentIncrement
        ) {
            $this->removeParsedAt(count($this->parsed) - 1);
            return;
        }

        $this->emit(new Token\TIndentDecrement(AToken::SYNTHETIC, ''));
    }

    public function blankLine() : void
    {
        if (! Token\TBlankLine::mayFollow($this->parsed)) {
            return;
        }

        $this->removeTrailingSpaces();

        if (
            ! (
                count($this->parsed) > 0
                && $this->parsed[count($this->parsed) - 1]
                    instanceof Token\TLineBreak
            )
        ) {
            $commentIndex = $this->source->findUpcomingInlineComment();

            if ($commentIndex !== null) {
                $this->source->replaceCommentAt($commentIndex, blankLine: true);
                return;
            }
        }

        $this->lineBreak();
        $this->emit(new Token\TBlankLine(T_WHITESPACE, "\n\n"));
        $this->lineBreak();
    }

    public function removeTrailingBlankLine() : void
    {
        $this->scanParsedTrail(
            function (AToken $token, int $i) : ?bool {
                if ($token instanceof Token\TBlankLine) {
                    $this->removeParsedAt($i);
                    return true;
                }

                return $token->is([AToken::SYNTHETIC, T_WHITESPACE]) ? null : false;
            },
        );
    }

    public function removeTrailingLineBreaks() : void
    {
        $this->scanParsedTrail(
            function (AToken $token, int $i) : ?bool {
                if ($token instanceof Token\ALineBreaking) {
                    $this->removeParsedAt($i);

                    return null;
                }

                return $token->is([AToken::SYNTHETIC, T_WHITESPACE]) ? null : false;
            },
        );
    }

    public function lineBreak(bool $takeComment = true) : void
    {
        $this->removeTrailingSpaces();

        if (
            count($this->parsed) > 0
            && $this->parsed[count($this->parsed) - 1] instanceof Token\TLineBreak
        ) {
            return;
        }

        $commentIndex = $takeComment
            ? $this->source->findUpcomingInlineComment()
            : null;

        if ($commentIndex !== null) {
            $this->source->replaceCommentAt($commentIndex, blankLine: false);
            return;
        }

        $this->emit(new Token\TLineBreak(T_WHITESPACE, "\n"));
    }

    private function removeTrailingSpaces() : void
    {
        $this->scanParsedTrail(
            function (AToken $token, int $i) : ?bool {
                if ($token instanceof Token\TSpace) {
                    $this->removeParsedAt($i);
                    return null;
                }

                return $token->is([AToken::SYNTHETIC, T_WHITESPACE]) ? null : false;
            },
        );
    }

    public function space() : void
    {
        // Safety net: space() is called from within parsing which
        // always has at least one already-parsed token (the PHP opening
        // tag); calling on a fresh parser is a bug in the caller, not a
        // user-reachable path. Pinned by ParserInvariantsTest.
        if (count($this->parsed) === 0) {
            return;
        }

        $found = $this->scanParsedTrail(
            fn (AToken $token) : ?bool => match (true) {
                $token instanceof Token\TSpace,
                $token instanceof Token\TLineBreak,
                $token instanceof Token\TPhpOpeningTagContinuation => true,

                $token->is([AToken::SYNTHETIC, T_WHITESPACE]) => null,
                default => false,
            },
        );

        if (! $found) {
            $this->emit(new Token\TSpace(T_WHITESPACE, ' '));
        }
    }

    /**
     * Scan backwards through parsed tokens — trail-walk semantics.
     *
     * Use this for whitespace-cleanup scans where you want to inspect the trail
     * of recently-emitted tokens but STOP when you encounter real content
     * (including comments). Whitespace and synthetic tokens are skippable; the
     * callback decides via its return value.
     *
     * For content-walks (find the previous PHP token, treating whitespace AND
     * comments AND splits as transparent), use `prevContentTokens()` instead.
     *
     * Callback receives (AToken $token, int $index) and returns:
     *
     * - null: skip this token, keep scanning
     * - true: stop scanning (found/handled)
     * - false: stop scanning (not found/not handled)
     *
     * @param callable(AToken, int):?bool $callback
     */
    private function scanParsedTrail(callable $callback) : bool
    {
        for ($i = count($this->parsed) - 1; $i >= 0; $i --) {
            $result = $callback($this->parsed[$i], $i);

            if ($result !== null) {
                return $result;
            }
        }

        return false;
    }

    private function emit(AToken $token) : void
    {
        $this->parsed[] = $token;
    }

    private function removeParsedAt(int $index) : void
    {
        $tail = array_slice($this->parsed, $index + 1);

        for ($i = count($this->parsed); $i > $index; $i --) {
            array_pop($this->parsed);
        }

        foreach ($tail as $token) {
            $this->parsed[] = $token;
        }
    }

    private function noSpace() : void
    {
        $this->scanParsedTrail(
            function (AToken $token, int $i) : ?bool {
                if ($token instanceof Token\TSpace) {
                    if (! $this->parsed[$i - 1]->is(T_OPEN_TAG)) {
                        $this->removeParsedAt($i);
                    }

                    return true;
                }

                return match (true) {
                    $token instanceof Token\TLineBreak => true,
                    $token->is([AToken::SYNTHETIC, T_WHITESPACE]) => null,
                    default => false,
                };
            },
        );
    }

    private function removePrevWhitespace() : void
    {
        $this->scanParsedTrail(
            function (AToken $token, int $i) : ?bool {
                if (
                    $token instanceof Token\TWhitespaceEol
                    || $token instanceof Token\TWhitespace
                ) {
                    $this->removeParsedAt($i);
                    return null;
                }

                return $token->is([AToken::SYNTHETIC, T_WHITESPACE]) ? null : false;
            },
        );
    }

    /**
     * @template T of AToken
     * @param class-string<T> $tokenClass
     * @return T
     */
    public function addNesting(PhpToken $source, string $tokenClass) : AToken
    {
        $token = $this->add($source, $tokenClass);
        $this->nestingStack->push($token);
        return $token;
    }

    /**
     * @param class-string<AToken> $tokenClass
     */
    public function pushNesting(PhpToken $source, string $tokenClass) : void
    {
        /** @var AToken */
        $token = new $tokenClass(
            $source->id,
            $source->text,
            $source->line,
            $source->pos,
        );

        $this->nestingStack->push($token);
    }

    /**
     * @param class-string $kind
     */
    public function atNesting(string $kind, string ...$kinds) : bool
    {
        return $this->nestingStack->at($kind, ...$kinds);
    }

    /**
     * @return class-string
     */
    public function getNesting() : string
    {
        return $this->nestingStack->getClass();
    }

    /**
     * @return array<int, class-string<AToken>>
     */
    public function listNesting() : array
    {
        return $this->nestingStack->listAll();
    }

    public function inEncapsedString() : bool
    {
        return $this->nestingStack->inEncapsedString();
    }

    /**
     * Begins the body after a control structure's header: a lone statement
     * gets braces, and a braced body, an alternative-syntax body, or an
     * empty body that nothing goes on from is left as it is.
     */
    public function beginBody(PhpToken $source) : void
    {
        $next = $this->source->peek();

        if ($next?->is(['{', ':']) === true) {
            return;
        }

        if (
            $next?->is([';', T_CLOSE_TAG]) === true
            && ! $this->nestingStack->isContinuedBy($this->source->peek(1))
        ) {
            return;
        }

        $this->parse($source, Token\TOpeningBraceless::class);
    }

    /**
     * Parse now the comment that the last statement's line break took, so
     * a closing brace added after the statement comes after the comment.
     */
    public function parseTakenComment() : void
    {
        $index = $this->source->findTakenInlineComment();

        if ($index === null) {
            return;
        }

        $this->source->setOffset($index);
        $comment = $this->source->current();

        /** @var class-string<AToken> $tokenClass */
        $tokenClass = $this->getTokenClass($comment);
        $this->parse($comment, $tokenClass);
    }

    public function endBracelessBody(PhpToken $source) : void
    {
        $this->parseTakenComment();
        $brace = new PhpToken($source->id, '}', $source->line, $source->pos);
        $this->parse($brace, Token\TClosingBrace::class);
    }

    /**
     * The token that ends the statement at the current nesting, as a
     * semicolon or a closing tag does. When the statement itself has an
     * end, the ternaries and arrow functions it holds are popped first.
     *
     * @return ?class-string<Token\AToken&Token\AStatementEnd>
     */
    public function statementEnd() : ?string
    {
        $owner = $this->nestingStack->beneathTernary();

        if ($owner?->token instanceof Token\ACaseNesting) {
            $this->popTernaryNesting();
            return Token\TCaseColon::class;
        }

        if (
            $owner?->token instanceof Token\TConst || $owner?->endSemicolon !== null
        ) {
            $this->popTernaryNesting();
        }

        return match ($this->getNesting()) {
            Token\TConst::class
                => $this->atNesting(
                    Token\TConst::class,
                    Token\AClassBodyOpening::class,
                )
                ? Token\TConstEndSemicolon::class
                : Token\TNamespaceConstEndSemicolon::class,
            Token\TReturnColon::class
                => $this->atNesting(
                    Token\TReturnColon::class,
                    Token\TMagicMethod::class,
                )
                ? Token\TAbstractMagicMethodEndSemicolon::class
                : Token\TAbstractMethodEndSemicolon::class,
            default => $this->nestingStack->getEndSemicolon(),
        };
    }

    public function popTernaryNesting() : void
    {
        $this->nestingStack->popTernary();
    }

    /**
     * @param class-string<AToken> $closerClass
     */
    public function closeNesting(
        PhpToken $source,
        string $closerClass,
        string $openerClass,
        string ...$openerClasses,
    ) : AToken
    {
        $argCount = $this->nestingStack->getArgCount();
        $opener = $this->popNesting($openerClass, ...$openerClasses);

        if ($opener instanceof Token\ACommaListOpener) {
            $opener->argCount = $argCount;
        }

        $closer = $this->add($source, $closerClass);
        AToken::pair($opener, $closer);

        if ($closer instanceof Token\AMemberClosing) {
            $closer->closesStaticMember = $this->hasPrevStaticBefore($opener);
        }

        return $closer;
    }

    /**
     * Closes a braced body: removes the blank line before the brace,
     * outdents, and pairs the brace with its opener.
     *
     * @param class-string<AToken> $closerClass
     */
    public function closeBody(
        PhpToken $source,
        string $closerClass,
        string $openerClass,
        string ...$openerClasses,
    ) : void
    {
        $this->removeTrailingBlankLine();
        $this->indentDecr();
        $this->closeNesting($source, $closerClass, $openerClass, ...$openerClasses);
    }

    /**
     * Closes the braced body of a statement, and the braceless body the
     * statement makes up, if any.
     *
     * @param class-string<AToken> $closerClass
     */
    public function closeStatementBody(
        PhpToken $source,
        string $closerClass,
        string $openerClass,
        string ...$openerClasses,
    ) : void
    {
        $this->closeBody($source, $closerClass, $openerClass, ...$openerClasses);

        if ($this->atNesting(Token\TOpeningBraceless::class)) {
            $this->endBracelessBody($source);
        }
    }

    public function popNesting(string $expect, string ...$expects) : AToken
    {
        $token = $this->nestingStack->pop();
        $expected = false;

        foreach ([$expect, ...$expects] as $class) {
            $expected = $expected || $token instanceof $class;
        }

        // Safety net for parser bugs: a well-formed parse always pops
        // one of the expected nesting types. Reaching this throw means
        // the parser's internal invariants are violated — fail loud
        // with a diagnosable message instead of silently producing
        // misaligned output. Pinned by ParserInvariantsTest.
        if ($token === null || ! $expected) {
            $actual = $token !== null ? get_class($token) : '';

            throw Exception::fromParser(
                "Expected to pop "
                    . implode('|', [$expect, ...$expects])
                    . ", got {$actual} instead",
                $this,
                $this->source->current(),
            );
        }

        return $token;
    }

    public function getPrevParsed(int $skip = 0) : ?AToken
    {
        foreach ($this->prevContentTokens() as $token) {
            if ($skip -- <= 0) {
                return $token;
            }
        }

        return null;
    }

    /**
     * Yield previous content tokens, newest → oldest — content-walk semantics.
     *
     * Use this when you want to look back at the actual previous PHP token(s),
     * treating whitespace, splits, comments, and other ignorables as
     * transparent. The yielded keys are the original parsed-array indices.
     *
     * For trail-walk scans where comments STOP the search (e.g. blank-line
     * placement decisions), use `scanParsedTrail()` instead.
     *
     * @return \Generator<int, AToken>
     */
    private function prevContentTokens(?int $fromIndex = null) : \Generator
    {
        $i = $fromIndex ?? count($this->parsed) - 1;

        for (; $i >= 0; $i --) {
            $token = $this->parsed[$i];

            if (! $token->isIgnorable()) {
                yield $i => $token;
            }
        }
    }

    public function getParsedCount() : int
    {
        return count($this->parsed);
    }

    public function getParsedAt(int $index) : AToken
    {
        return $this->parsed[$index];
    }

    public function swapParsedAt(int $a, int $b) : void
    {
        [
            $this->parsed[$a],
            $this->parsed[$b],
        ] = [$this->parsed[$b], $this->parsed[$a]];
    }

    public function hasPrevLineBreak() : bool
    {
        return $this->hasPrev(Token\ALineBreaking::class);
    }

    public function hasPrev(string $class) : bool
    {
        return $this->scanParsedTrail(
            fn (AToken $token) : ?bool => match (true) {
                $token instanceof $class => true,
                $token->is([AToken::SYNTHETIC, T_WHITESPACE]) => null,
                default => false,
            },
        );
    }

    /**
     * Whether a statement has begun, and not yet ended, since the last
     * opening tag.
     */
    public function inStatement() : bool
    {
        return $this->scanParsedTrail(
            fn (AToken $token) : ?bool => match (true) {
                $token->endsStatement() => false,
                $token->isIgnorable() => null,
                default => true,
            },
        );
    }

    public function atClassBody() : bool
    {
        return $this->atNesting(Token\TClasslikeOpeningBrace::class)
            || $this->atNesting(
                Token\TAnonymousClassOpeningBrace::class,
                Token\TAnonymousClass::class,
            );
    }

    public function isTypeContext() : bool
    {
        $prevPrev = $this->getPrevParsed(skip: 1);

        return $prevPrev instanceof Token\ATypeOpener
            || $prevPrev instanceof Token\ATypeContinuation
            || $prevPrev instanceof Token\TConst;
    }

    public function followsChainLink() : bool
    {
        $opener = null;

        foreach ($this->prevContentTokens() as $i => $token) {
            if ($opener !== null) {
                if ($token === $opener) {
                    $opener = null;
                }

                continue;
            }

            if ($token->openingToken !== null) {
                $opener = $token->openingToken;
                continue;
            }

            if ($token instanceof Token\TVariable) {
                foreach ($this->prevContentTokens($i - 1) as $before) {
                    return $before instanceof Token\AnObjectOperator
                        || $before instanceof Token\TMemberDoubleColon;
                }

                return false;
            }

            return $token instanceof Token\TMethodCallName
                || $token instanceof Token\TPropertyAccessName
                || $token instanceof Token\TStaticMethodCallName
                || $token instanceof Token\AnObjectOperator
                || $token instanceof Token\TMemberDoubleColon;
        }

        return false;
    }

    private function hasPrevStatic() : bool
    {
        return $this->hasPrevStaticFrom(count($this->parsed) - 1);
    }

    private function hasPrevStaticBefore(Token\AToken $before) : bool
    {
        foreach ($this->prevContentTokens() as $i => $token) {
            if ($token === $before) {
                return $this->hasPrevStaticFrom($i - 1);
            }
        }

        // @codeCoverageIgnoreStart
        // Reachable only by constructing a parser state where $before was
        // pushNesting'd but never added to $parsed; in practice every
        // AMemberClosing opener goes through addNesting. A test would just
        // assert "false stays false" which does not exercise useful
        // behavior.
        return false;
        // @codeCoverageIgnoreEnd
    }

    private function hasPrevStaticFrom(int $fromIndex) : bool
    {
        foreach ($this->prevContentTokens($fromIndex) as $token) {
            if ($token instanceof Token\TStatic) {
                return true;
            }

            // stop at class body boundaries or previous member endings
            if (
                $token instanceof Token\AMemberClosing
                || $token instanceof Token\AClassBodyOpening
                || $token instanceof Token\TAnonymousFunctionOpeningBrace
            ) {
                return false;
            }
        }

        return false;
    }

    public function handleModifier() : void
    {
        $modifiers = [];
        $i = $this->source->offset();
        $count = $this->source->count();

        while ($i < $count) {
            $source = $this->source->getAt($i);

            if ($source->is(T_WHITESPACE)) {
                $i ++;
                continue;
            }

            if (! isset(self::MODIFIER_PRIORITY[$source->id])) {
                break;
            }

            $modifiers[] = $source;
            $i ++;
        }

        foreach ($modifiers as $idx => $mod) {
            if ($idx > 0) {
                $this->space();
            }

            /** @var class-string<AToken> $tokenClass */
            $tokenClass = $this->getTokenClass($mod);
            $this->add($mod, $tokenClass);
        }

        $this->space();
        $this->source->setOffset($i - 1);
    }
}
