# Change Log

## 0.23.0

- **Styled a corpus of real-world code.** Ran the Declaration, PER-CS 3.0,
  Doctrine, and Symfony formats over 149,454 unique PHP files from
  open-source projects and fixed what that turned up: crashes, output PHP
  could not parse, output that changed again on a second run, and changes
  in meaning. The styler now refuses code that PHP cannot parse (see
  below) instead of styling it as best it can.

- **Parsing.** DNF types, `static` in nullable and union types, by-reference
  parameters after literal types, `instanceof static`, property hooks on
  promoted parameters and in anonymous classes, anonymous-class arguments,
  interfaces and trait uses, closures that return by reference,
  first-class callables, keywords used as names, goto labels, heredocs,
  and explicit interpolation all parse and print correctly.

- **Closing tags and templates.** A closing tag ends whatever statement a
  semicolon would, including braceless bodies, case labels, `do`-`while`
  and `declare`; HTML at the end of a file is left as written.

- **Comments.** Comments stay where they were written: after a comma in an
  attribute group or trait use, inside import groups and with imports
  dropped as unused, in empty bodies, beside Yoda operands, and before a
  closing tag.

- **Line splitting.** Lines that a later pass leaves over the limit are
  split again; the pieces of a split statement indent from the bracket
  each one starts in; nothing inside a string is split; a line that a
  tool's annotation covers (PHPStan, PHPUnit coverage, PHPCS) is kept
  whole; and a long grouped import splits one import to a line.

- **Blank lines.** Blank lines around a split statement go only between
  statements, and none go right inside brackets, between a header and its
  brace, or before a docblock inside a list or a statement.

- **PHP 8.5 and 8.6.** CI now tests PHP 8.1 through 8.6 on Linux and
  Windows, and fails on any deprecation; styling on PHP 8.5 no longer
  prints a deprecation notice for a `null` array key in the line splitter.

### Changed (potentially breaking for everyone)

- The styler refuses code that the running PHP cannot parse. It throws an
  `Exception` with PHP's own message and line (for example, "PHP 8.4
  cannot parse this code: syntax error, unexpected end of file on line
  3"), and the commands report the file as failed and leave it as it is.
  Before, the styler styled such code as best it could, which could print
  odd or unstable output. Because the check uses the grammar of the PHP
  that runs the styler, run it with a PHP at least as new as the syntax
  the code uses (8.4 for property hooks, for example).

- `integer`, `double`, `real`, and `boolean` stay as written in type
  declarations. PHP reads them there as class names, not as `int`,
  `float`, and `bool`, but every format printed them as the scalar types,
  which changed what the code means: a parameter typed with an imported
  `Integer` class came out as `int`, and its import was dropped as unused.
  To keep converting them, add the new `ConvertLongTypeNames` rule ahead
  of the format's other rules (see Added).

### Added

- `ConvertLongTypeNames` token rule, in no format by default: prints
  `integer`, `double`, `real`, and `boolean` in a type declaration as
  `int`, `float`, `float`, and `bool`, except where only a class may go
  (a `catch` type or a member of an intersection type). It changes what
  the code means, so add it only when those words never name a class in
  your code. List it before `NormalizeImports` and `NormalizeTypeOrder`,
  or the output changes again on the next run:

  ```php
  $format = new DeclarationFormat();
  $format->rules = [ConvertLongTypeNames::class => []] + $format->rules;
  ```

- `Linter` checks code with PHP's own parser and throws an `Exception`
  when PHP cannot parse it; `Styler` runs it before parsing.

- `annotationScopes` format setting: a line in the scope of a tool's
  annotation is never split, and no brace is moved off it. Each annotation
  maps to `'same_line'` (the line it ends) and/or `'next_line'` (the line
  after it, when it stands alone). Defaults cover the PHPStan, PHPUnit
  coverage and PHPCS ignores; pass `annotationScopes` to a format's
  constructor to add or change one, or map one to `[]` to turn it off.

- `Parser::followsOperand()` and the `AnOperandEnd` marker interface tell
  whether the last token ends an operand, which decides whether a `[` or
  `(` after it indexes or calls, and whether a sign, `++`, or `--` after it
  is binary or postfix. `AnExpressionClosingBrace` now extends
  `AnOperandEnd`.

- `TBlankLine::mayFollow()` tells whether a blank line may come after a
  run of tokens (not after another blank line, nor after an opening brace
  or colon); the parser and the token rules that add blank lines all ask
  it, and token rules add one with `TBlankLine::appendTo()`. Line rules
  make a blank line with `Line::blank()`.

- `Source::hasContentAhead()` tells whether anything but whitespace comes
  after the current token: code, a comment, a tag, or inline HTML. Use it
  to ask whether anything follows; `Source::peek()` passes over comments
  and opening tags to find the next token of code.

- `Parser::statementEnd()` names the token that ends the statement at the
  current nesting. A semicolon parses it; a closing tag, which ends the
  statement in its place, calls its `close()` from the new `AStatementEnd`
  interface, which closes the statement's nesting and prints nothing.

- `AToken::isContinuedBy()` tells whether the code after a structure's
  closing brace goes on with it (`else` after `if`, `catch` after `try`,
  `while` after `do`), and the `ABracelessOwner` marker names the
  structures whose body may go without braces.

- `Parser::closeBody()` and `Parser::closeStatementBody()` close a braced
  body for a closing-brace token; the second also ends the braceless body
  the statement makes up, if any.

- `Parser::beginBody()` decides, after a control structure's header,
  whether its body gets braces.

- `APhpClosingTag` is the base of `TPhpClosingTag` and
  `TPhpClosingTagContinuation`. Its `$statementEnd` holds the end token of
  the statement the tag ends, as a semicolon there would have parsed, and
  `RemovePhpClosingTag` puts that token in the tag's place instead of a
  plain `TSemicolon`. `Parser::newToken()` makes a styled token without
  adding it.

- `AMemberNormalizer::memberEndings()` gives the line each member of a
  class body ends on and the token that closes it, taking a closing tag
  as the statement end it stands in for; `NormalizeMemberOrder` and
  `NormalizeMemberSpacing` both use it.

### Renamed (potentially breaking for custom styles and library extenders)

- `Rule\LineRule\NormalizeTrailingCommas` is now
  `Rule\TokenRule\NormalizeTrailingCommas`; rename it in custom `rules`.

- `TAnonymousOpeningBrace` and `TAnonymousClosingBrace` are now
  `TAnonymousClassOpeningBrace` and `TAnonymousClassClosingBrace`; closures
  use the new `TAnonymousFunctionOpeningBrace` and
  `TAnonymousFunctionClosingBrace`. Re-key custom styles.

### Removed (potentially breaking for library extenders)

- `Parser::isPrevStaticPropertyAccess()`; use `Parser::followsChainLink()`

- `Line::$wasSplit`; use `Line::source()`

- `AStatementNesting`; a closing tag now ends whatever statement a
  semicolon would, through `Parser::statementEnd()`

- The classes that closed a braceless body by owner: `TContinuationBraceless`,
  `TIfContinuationBraceless`, `TElseifContinuationBraceless`, and the
  `T*ClosingBraceless` for `declare`, `do`, `else`, `elseif`, `for`,
  `foreach`, `if` and `while`, with their styles. A braceless body now ends
  through `TClosingBrace`, as a braced one does.

- The `CLOSING_BRACELESS` and `CONTINUATION_BRACELESS` token constants,
  their `Nesting` properties and `NestingStack` getters, and
  `Parser::continuesBracelessIf()`; implement `ABracelessOwner` and
  `isContinuedBy()` instead.

### Changed (potentially breaking for library extenders)

- A token's `END_SEMICOLON` must name a class that implements
  `AStatementEnd`; move the nesting work of its `parse()` into `close()`.

- `Line::collectExpansionPairs()`: each pair is now `[$openerPos,
  $closerPos]`, without the opener's `int $argCount`; pass the opener to
  the new `Line::isExpandedInside()` instead

- `Line::slice()` takes a fourth argument, `bool $isExpanded`, which
  sets the new line's `isExpanded` (it was always `false`)

- `ASplittable::ELEMENT_BRACKET` is now 400 (was 180); the new
  `ASplittable::DEFERRED` ranks splits inside `->{...}` and `::{...}` after
  those outside.

- `AMemberNormalizer` now implements `apply()`; subclasses implement
  `normalizeRegion(array $lines, array $region)` instead.

- A `TPhpOpeningTagContinuation` that starts its own line no longer ends
  in its line break; a `TLineBreak` follows it, as one follows a
  `TPhpOpeningTag`.

- `AToken::isOpener()` is false for a bracket inside a string, and
  `Line::getTopLevelTokens()` leaves out every token inside a string; the
  `Assembler` marks those tokens with the new `AToken::$interpolated`.

- `TImplementsComma` extends `AToken`, not `ASplittableComma`, so the
  splitter no longer breaks a line at it as a list comma; it adds its own
  split point, except in an anonymous class.

- A `TInlineHtml` that holds only a byte-order mark is ignorable, so
  `Parser::getPrevParsed()` passes over it as it passes over the opening
  tag.

- `AUseGroupOpener` is an abstract class that extends `ACommaListOpener`,
  not an interface. The braces of an import group are now a nesting pair,
  so the line splitter expands a long group one import to a line, as it
  expands an array.

### Changed (potentially breaking for custom styles)

- An empty body (`if ($a);`, `else;`, or a `for`, `foreach`, `if`,
  `elseif`, or `else` that a closing tag ends) no longer gets braces, as
  an empty `while`, `for`, `foreach`, or `declare` body already did. Its
  semicolon is the new `TIfEndSemicolon`, `TElseifEndSemicolon`, or
  `TElseEndSemicolon`. An empty body that an `else`, `elseif`, or a `do`'s
  `while` goes on from keeps its braces.

- A style set on a token class now applies to the classes that extend it,
  key by key, except where a style on the nearer class sets the same key
  (to `null`, if need be). A style on `TFunction` or `TFunctionName`, for
  example, now reaches magic methods (`TMagicMethod`, `TMagicMethodName`)
  as well. The built-in formats print as before.

- An own-line docblock that leads an element of an array, argument or
  parameter list, or match is now a `TDocCommentInList`, with no blank line
  before it. It extends `TDocComment`, so styles keyed on `TDocComment`
  reach it only for the keys its own style leaves unset.

- An own-line docblock inside a statement, as between the links of a
  chain or after an attribute, is now a `TDocCommentInStatement`, with a
  line break but no blank line before it. It extends `TDocComment`, so
  styles keyed on `TDocComment` reach it only for the keys its own style
  leaves unset.

- `blankLineBefore` applies to a token only where it starts a statement
  after the start of the code, the end of a statement, or a goto label:
  not where it goes on with an expression (`$x = yield $y`,
  `$a ?? throw new E()`), nor first in a block after a comment. Comments
  still take it anywhere.

- After a ternary or arrow function, the semicolon that ends a property,
  enum case, property hook, `for` clause, `echo`, or `static` declaration
  is now that statement's own (`TPropertyEndSemicolon`,
  `TEnumCaseEndSemicolon`, `TPropertyHookGetSemicolon`, `TForSemicolon`,
  `TEchoEndSemicolon`, and so on), not a `TTernaryEndSemicolon`,
  `TElvisEndSemicolon`, or `TFnEndSemicolon`.

- A comma inside an import group (`use Foo\{Bar, Baz}`) is now a
  `TUseGroupComma`, which extends `ASplittableComma`; `TUseComma` keeps
  the commas of `use Foo, Bar`. A `function` or `const` before one item of
  a group no longer changes how the later items parse: in
  `use Foo\{function bar, Baz}`, `Baz` is a `TUnqualifiedName` and the
  group closes with a `TUseClosingBrace`.

- In an attribute group split apart (`#[Foo, Bar]` to `#[Foo] #[Bar]`),
  each name after the first is now a `TUnqualifiedName`, as the first one
  is, not a `TUnknownString` or, before arguments, a `TFunctionCallName`.
  The name of a native function there keeps its case: `#[Foo, Assert(1)]`
  no longer prints `#[assert(1)]`.

### Changed (potentially breaking for custom formats)

- Blank lines around split statements now come from the
  `InsertBlankLinesAroundSplits` line rule, not the Splitter; a custom
  format that overrides `$rules` must list it to keep them.

## 0.22.0

- **Reached 100% line coverage.** Added several rounds of tests (resilience
  tests for invalid input, invariant tests for pathological parser state,
  member-spacing tests for abstract magic methods and property hooks,
  vendor-format tests for Symfony, etc.). Converted several `@codeCoverageIgnore`
  annotations into real tests where a test could meaningfully pin the
  invariant being protected; kept annotations where the guarded path is
  genuinely unreachable (platform-specific branches, I/O wrappers, kernel-level
  failures, or double-guards behind upstream rewrites).

- **Internal cleanup.** Extracted `src/Token/DocblockParsing` trait to
  consolidate the duplicated `getDocblock()` method across 16 comment-token
  classes. Removed dead `parse()` methods from tokens that are only produced
  via `$parser->add()` / `$parser->addNesting()` rather than dispatched through
  `Parser::parse()` (e.g., `TUnion`, `TIntersection`, `TUnaryMinus`/`Plus`,
  `TSpread`/`VariadicEllipsis`, `TFunctionName`, `TDynamicMember`/`VariableOpeningBrace`,
  `TEncapsedArrayElementOpeningBracket`, `TCaseFallthroughColon`, and all
  `TUse*Brace` variants). Removed dead branches in `TClass::parse()` (the
  `::class` case, superseded by `TDoubleColon::reclassifyNextAsName()`),
  `TNew::parse()`, and `TPrint::parse()` (the `function new()` /
  `function print()` method-name cases, likewise handled upstream).

### Removed (potentially breaking for library extenders)

- `Styler::fromConfig()` (public static)
- `Line::findBestPair()` (public)
- `TSplit::shouldSkipFirst()` (public, inherited by every `TSplit*` subclass)
- `NestingStack::isEmpty()` (public)
- `parse()` overrides on internally-dispatched tokens (listed above); these
  now inherit `AToken::parse()`, which applies `spaceAfter` per style if the
  style does not set `spaceAfter: false`
- `PlainFormat::set*` setters (`setClassBracePosition`,
  `setFunctionBracePosition`, `setControlBracePosition`, `setKeywordCase`,
  `setConcatenationSpacing`, `setReturnTypeColonSpacing`,
  `setBlankLineAfterBlock`): nullable `?string`/`?bool` parameters narrowed
  to `string`/`bool`. Every caller passed non-null values; the null-return
  branches were dead.

## 0.21.0

- **Added `init` command.** Copies the default `php-styler.php` config file to
  the current directory. Will not overwrite an existing config file.

- **Added `debug` command.** Prints source context around parse failures for
  diagnostics.

- **Added `clear-cache` command; caching re-enabled.** Cache validity is now
  determined by a content hash of each source file instead of config filemtime.
  Replaces the removed `--force` option on `apply`.

- **Backported to PHP 8.1.** The minimum PHP version is now 8.1 (was 8.4).

- **Per-file error collection.** `apply`, `check`, and `diff` now collect
  styling errors per file instead of halting on the first failure. All
  throwables are caught. `var_export` removed from exception messages.

- **Bitwise `|` and `&` splittable.** Long lines split at bitwise operators;
  `&` is disambiguated from type intersection in non-type contexts.

- **`instanceof` splittable at `COMPARISON` priority.**

- **Splitting skipped inside `<?= ?>` blocks** to preserve inline output
  context.

- **Column-aware line length for mixed PHP/HTML.** `TInlineHtml` no longer
  inflates PHP line length measurements.

- **Continuation PHP tag tokens** (`TPhpOpeningTagContinuation`,
  `TPhpEchoOpeningTagContinuation`, `TPhpClosingTagContinuation`) for mixed
  PHP/HTML files, plus a `RemoveLeadingWhitespace` rule stripping
  whitespace-only `TInlineHtml` from file start.

- **Fluent chain split tracked at parse time** via `chainIndex`/`chainPosition`,
  preventing the splitter from orphaning chain-start variables. Also fixes a
  fluent chain regression.

- **`NormalizeImports` now recognizes function/const imports that are actually
  used,** and no longer removes them as unused.

- **Fixes:**
  - `array` now correctly classified as a type in union/intersection
    declarations.
  - Latent ternary bug fixed by adding `TStaticVar` to `AStatementNesting`.
  - Stacked statement-level nesting now pops after ternary/elvis end-semicolon
    via `AStatementNesting` interface.
  - Array brackets no longer expanded inside string interpolation.
  - Bare braces now push onto the nesting stack, preventing them from stealing
    enclosing structure nesting.
  - `TPhpClosingTag` pops ternary and `TEcho` nesting on `?>`; `TElseif`/`TElse`
    no longer pop colon nesting after a continuation brace.
  - Braceless bodies now close after brace-closed statements.
  - `NormalizeMemberOrder` no longer treats instance methods containing
    `static fn` as static.
  - Trailing commas no longer inserted inside `empty()` or `eval()`.
  - Single-line comments no longer absorb subsequent code when the splitter
    places them mid-line.
  - Nested ternary parsing fixed by popping completed inner ternary/elvis
    nesting.
  - Broader recognition of keywords as function names.

- **Parser refactoring:**
  - Extracted `Source` collaborator from `Parser`; call sites use
    `$parser->source` directly.
  - Unified backward-scan-through-parsed via a shared generator; renamed
    `parsedBackward` → `prevContentTokens`.
  - `$nestingStack` exposed publicly; single-caller wrappers removed.
  - Added `ALineBreaking` marker; collapsed two instanceof chains.
  - Deleted dead `parenDepth` tracking and `Parser` shadow counters.
  - Hoisted `splitBefore`/`splitAfter` into abstracts (`AComparison`,
    `ASplittableComma`, arithmetic operators).
  - `expandPriority()` moved to `EXPAND_PRIORITY` class constant.
  - Unified `reclassifyNext*` methods on a shared primitive.
  - Unified `hasPrevStatic` and `hasPrevStaticBefore`.
  - Deduplicated `TObjectOperator` / `TNullsafeObjectOperator` and
    opener/closer pair walks.
  - Promoted `AnOpeningStructure` to an abstract class.
  - Moved `BRACELESS` maps onto nesting-token constants.

## 0.20.0

- **Added `NormalizeMemberOrder` line rule.** Reorders class members into a
  configurable canonical order: trait uses, enum cases, constants, properties,
  magic methods, then regular methods. Accepts an `order` parameter to customize
  the sequence. Blank lines between reordered members are determined by the
  `blankLineAfter` token style. Skips reassembly when order is unchanged.
  Included in `DeclarationFormat` by default.

- **Converted `NormalizeMemberSpacing` from TokenRule to LineRule.** Now runs
  after assembly and splitting, giving it access to line structure. Sole
  authority for overriding default inter-member spacing (e.g., collapsing blank
  lines between consecutive constants). Added `betweenMagicMethods` parameter.

- **Fixed anonymous class constants and properties not getting specialized
  ending tokens.** `TSemicolon` now recognizes `TAnonymousOpeningBrace` as a
  class body context, so constants get `TConstEndSemicolon` and properties get
  `TPropertyEndSemicolon` inside anonymous classes.

- **Added magic method tokens.** The parser now identifies PHP magic methods
  (`__construct`, `__destruct`, `__toString`, etc.) at parse time via
  `TMagicMethod`, `TMagicMethodName`, `TMagicMethodClosingBrace`, and
  `TAbstractMagicMethodEndSemicolon` tokens. Only recognized PHP magic method
  names are classified; user-defined `__` methods are not affected.

- **Fixed `InsertPublicVisibility` not inserting `public` after method bodies.**
  The scope stack was never popped for closing structures because
  `AClosingStructure.openingToken` points to the semantic token (e.g.
  `TFunction`), not the brace token (`TFunctionOpeningBrace`), so the
  `AnOpeningStructure` instanceof check always failed.

- **Fixed context-dependent keyword parsing.** PHP keywords used as names after
  `::`, `->`, and `?->` (e.g., `Foo::match()`, `$obj->static`) are now
  reclassified as `T_STRING` before dispatch, routing them through
  `TString::parse()`. Similarly, keywords used as named argument names (e.g.,
  `case:` in function calls) are reclassified by `TArgsOpeningParen` and
  `TArgsComma`.

- **Added `AMemberClosing` interface** on member-ending tokens with
  `memberType()` method and `closesStaticMember` property. Eliminates
  instanceof chains in member ordering/spacing rules. Member type constants
  (`CONSTANT`, `PROPERTY`, `METHOD`, `MAGIC_METHOD`, `ENUM_CASE`, `USE_TRAIT`)
  defined on the interface.

- **Added `AMemberNormalizer` abstract base class** with shared
  `findClassBodyRegions()` for `NormalizeMemberOrder` and
  `NormalizeMemberSpacing`.

- **Removed `cache` parameter from `Config`.** The `--force`/`-f` option on the
  `apply` command has also been removed. All files are now formatted on every
  run.

- **Extracted `NestingStack` from `Parser`.** The nesting stack (push, pop, and
  query operations for tracking nested structures during parsing) has been moved
  from inline `Parser` logic to a dedicated `NestingStack` class, including
  `inEncapsedString()` and `popTernary()` methods.

- **Parser refactoring:**
  - `AToken::new()` static factory replaces direct construction; `$style` and
    `$parenDepth` are `public private(set)`.
  - `AToken::pair()` encapsulates bidirectional opener/closer token linking.
  - `add()` broken into `applyStyleBefore()`, `createToken()`,
    `applyStyleAfter()`.
  - `scanParsedTrail()` helper deduplicates 6 backwards-scanning methods.
  - `replaceLastSplit()` O(n) → O(1) via cached index.
  - `inEncapsedString()` reduced to single `AnEncapsedStringOpening` instanceof.
  - `popTernaryNesting()` uses `ATernaryNesting`/`AFnNesting` marker interfaces.
  - `endBracelessBody()` match expression → constant maps.
  - `Nesting` caches class name, opening brace, closing brace, and end semicolon
    from token constants.
  - Brace/semicolon dispatch (`TOpeningBrace`, `TClosingBrace`, `TSemicolon`)
    replaced large match expressions with constant lookups on nesting tokens
    (`OPENING_BRACE`, `CLOSING_BRACE`, `END_SEMICOLON`).
  - All Parser properties changed from `protected` to `private`; `$lastSplit`
    is `public private(set)`.
  - Dead property `$lastAddedIndex` removed.

## 0.19.1

- **Fixed `NormalizeImports` truncating output at closure `use` clauses.** The
  rule mistakenly treated the `use` keyword in `function () use ($var)` as a
  file-level import, consuming all remaining tokens and silently dropping them
  from output. Introduced a new `TUseVariables` token class to distinguish
  closure variable bindings from import statements at the parser level.

## 0.19.0

- **Most transforms extracted to rules.** Most source-manipulating behavior has
  been removed from token `parse()` methods. The parser and tokens now specify
  only formatting changes (spacing, line breaks, blank lines). Other
  transformations are implemented as rules applied after parsing:

  - `ConvertToShortArraySyntax` — converts `array()` to `[]`
  - `ConvertToShortListSyntax` — converts `list()` to `[]`
  - `ConvertVarToPublic` — converts `var` to `public`
  - `ExpandConstDeclarations` — expands `const A = 1, B = 2` into separate declarations
  - `ExpandGroupedImports` — expands `use Foo\{Bar, Baz}` into individual statements
  - `ExpandPropertyDeclarations` — expands `public int $a, $b` into separate declarations
  - `InsertNewParens` — adds `()` to bare `new Foo`
  - `InsertPublicVisibility` — adds `public` to class functions/consts without visibility
  - `RemoveEmptyAnonymousClassParens` — removes empty `()` from `new class()`
  - `RemoveEmptyAttributeParens` — removes empty `()` from `#[Attr()]`
  - `RemoveLanguageConstructParens` — removes optional parens from `echo()`, `print()`, etc.
  - `RemovePhpClosingTag` — removes trailing `?>`
  - `RemoveRepeatedSemicolons` — removes duplicate `;;`
  - `NormalizeModifierOrder` — sorts modifiers by priority (abstract/final, visibility, static, readonly)

- **Rules have organized into separate namespaces:** `PhpStyler\Rule\TokenRule\*`
  and `PhpStyler\Rule\LineRule\*`.

- **New marker interfaces on token classes.**

  - `AComparisonOperator` — TIsIdentical, TIsNotIdentical, TIsEqual, TIsNotEqual
  - `ALiteral` — TNull, TTrue, TFalse, TIntegerLiteral, TFloatLiteral, TStringLiteral
  - `AUnaryPrefixOperator` — TNot, TUnaryMinus, TUnaryPlus, TTilde
  - `AModifier` — all 10 modifier token types
  - `AType` — all 21 type-declaration token types
  - `AUseGroupOpener` / `AUseGroupCloser` — use-group brace tokens
  - `ACommaListOpener` — opener tokens with `commaClass()` method

- **Abstract property hooks on one line.** Interface property hooks and abstract
  class property hooks (`{ get; }`, `{ set; }`, `{ get; set; }`) now render on a
  single line instead of expanding to multiple lines. When both `get` and `set`
  are present, `get` is always placed before `set` regardless of source order.

- **parseAs reduced.** `DeclarationFormat::$parseAs` reduced from 6 entries to 2.
  `TElse→TElseAsElseIf` and `TVariable→TVariableWithExplicitInterpolation`
  remain as parseAs (require downstream token reclassification that is impractical
  as a post-parse rule).

## 0.18.0

- **Binary and comparison operator splitting.** Long lines now split at binary
  arithmetic operators (`+`, `-`, `*`, `/`, `%`) and comparison operators (`<`,
  `>`, `<=`, `>=`, `==`, `!=`, `===`, `!==`, `<=>`) in addition to the
  previously supported boolean, coalesce, concatenation, and ternary operators.

- **Unified split strategy system.** All split strategies — operator splits,
  paren/bracket expansion, and condition paren expansion — are now unified into
  a single priority-ordered loop using `ksort()`. The former three-phase
  approach (condition parens, operator splits, paren fallback) is replaced by
  a flat strategy map where each strategy competes by priority.

- **Refined split priorities.** The two coarse operator split priorities
  (`LOOSE_OPERATOR` and `TIGHT_OPERATOR`) have been replaced with fine-grained
  priorities that follow PHP operator precedence. Paren/bracket expansion is
  now integrated into the same priority system. Lower numbers split first:

  | Priority | Constant | Splits at |
  |---|---|---|
  | 10 | `CONDITION_PAREN` | `if`/`while`/`for`/`foreach`/`switch`/`match` parens |
  | 20 | `ATTRIBUTE` | Attributes |
  | 30 | `FOR_SEMICOLON` | `for` semicolons |
  | 40 | `COMMA` | Commas |
  | 50 | `FOR_COMMA` | `for` commas |
  | 60 | `FN_ARROW` | `fn() =>` |
  | 70 | `TERNARY` | `?`, `:`, `?:` |
  | 80 | `COALESCE` | `??` |
  | 90 | `BRACKET` | Array literal `[...]` expansion |
  | 100 | `MATCH_ARROW` | `match` arm `=>` |
  | 110 | `BOOLEAN_OR` | `\|\|` |
  | 120 | `BOOLEAN_AND` | `&&` |
  | 130 | `COMPARISON` | `<`, `>`, `<=`, `>=`, `==`, `!=`, `===`, `!==`, `<=>` |
  | 140 | `ADDITION` | `+`, `-`, `.` |
  | 150 | `MULTIPLICATION` | `*`, `/`, `%` |
  | 160 | `FLUENT` | `->`, `?->`, `::` |
  | 170 | `OTHER_PAREN` | Args, params, expression parens |
  | 180 | `ELEMENT_BRACKET` | Array element access `$arr[...]` |

- **Polymorphic expansion priorities.** Opener tokens (`TIfOpeningParen`,
  `TArrayOpeningBracket`, `TArgsOpeningParen`, etc.) now declare their own
  expansion priority via `expandPriority()`. The Splitter discovers expansions
  by calling `Line::collectExpansionPairs()` instead of filtering with
  `instanceof` checks.

- **Match `=>` splitting.** `TMatchDoubleArrow` now implements
  `TSplittableOperator`, splitting at `MATCH_ARROW` priority (100). This
  ensures match arms split at `=>` before boolean or comparison operators
  within the arm condition.

- **Blank lines around split lines.** When a line is split into multiple lines,
  blank lines are automatically inserted above and below the split group to
  visually separate it from surrounding code. Blank lines are suppressed at block
  boundaries (after opening braces, before closing braces), after comments and
  docblocks (which stay attached to the next line), after attribute brackets, and
  before opening braces in brace-position configurations. Suppression is
  controlled by `blankLineBefore`/`blankLineAfter` style values (set to `false`
  to deny), which can be overridden per-token via the `styles` constructor
  parameter.

- **Style attached to tokens.** Each instance of `AToken` now carries its own
  `Style` instance, set during parsing. The `Style` class is now `readonly`.

- **Fluent chain improvement.** The base object now stays with its first method
  call when a fluent chain is split. All fluent split types
  (`TSplitMethodCall`, `TSplitPropertyAccess`, `TSplitStaticMember`,
  `TSplitStaticMethodCall`) now consistently skip the first split position via
  `shouldSkipFirst()`. The unused `$totalPositions` parameter has been removed
  from the `shouldSkipFirst()` signature.

- **`AToken` enhancements.** New polymorphic methods on the base token class:
  - `isContent()` — returns `true` by default, `false` for `TSplit` and
    `TSpace`. Replaces ~9 scattered `instanceof` checks.
  - `expandPriority()` — returns `null` by default; opener tokens override to
    declare their expansion priority.
  - `splObjectId()` — wraps `spl_object_id($this)` for shorter call sites.

- **Splitter simplifications.** Extracted `shouldInsertBlankLine()` predicate,
  `createLine()` helper with `wasSplit` propagation, and
  `advancePastComma()` method. Combined the double-loop in `expandCommas()`
  into a single pass. Replaced string-based dispatch in opener/closer
  expansion with direct method calls.

- **Extra paren/bracket indent.** Content inside parentheses or brackets gets one
  extra indent level when followed by a continuation line, improving readability
  of nested split expressions.

- **Performance improvements.** Comma splitting and the overall `Splitter` have
  been optimized, with improvements to `Line` and `Parser` as well.

## 0.17.0

### Overview

PHP-Styler has been rewritten from the ground up; a custom token-based parser
replaces the nikic/php-parser entirely. This eliminates the only non-trivial
external dependency, fixes longstanding comment-handling bugs, introduces a
declarative customization model, and adds parallel worker capability for
increased performance. The rewrite also allows a change from the BSD-3-Clause
license to the MIT license.

### Breaking Changes

- **PHP 8.4 required.** The minimum PHP version is now 8.4 (was 8.1).

- **`nikic/php-parser` removed.** PHP-Styler now uses PHP's built-in `PhpToken`
  lexer. The only runtime dependency is `pmjones/auto-shell` for the CLI.

- **Configuration API changed.** `Config` no longer accepts a `Styler` instance.
  It accepts a `Format` instance instead:

  ```php
  // old
  new Config(styler: new Styler(lineLen: 84), files: ..., cache: ...);

  // new
  new Config(files: ..., cache: ..., format: new PlainFormat(lineLen: 84));
  ```

- **Customization model replaced.** Extending `Styler` and overriding `s*()`
  methods is gone. All customization is now declarative through `Format` objects
  using `styles`, `rules`, and `parseAs` arrays. See `UPGRADE.md` for migration
  details.

- **Default line length changed.** `DeclarationFormat` defaults to 84 characters
  (was 88). `PlainFormat` retains the 88-character default.

### New Features

#### Format System

A new `Format` interface replaces the monolithic `Styler`. Two built-in
implementations:

- **`PlainFormat`** — minimal formatting, no structural rules. Constructor
  parameters for brace placement, keyword case, concatenation spacing, return
  type colon spacing, and blank-line-after-block behavior.

- **`DeclarationFormat`** — opinionated defaults for class files: next-line
  braces, import sorting, type ordering, trailing-comma normalization, and more.

#### Vendor Formats

Pre-built formats approximating well-known coding standards:

- **`Percs30Format`** — PER Coding Style 3.0 (120-char lines, collapsed empty
  bodies, nowdoc conversion)
- **`SymfonyFormat`** — Symfony (120-char lines, yoda conditions, no
  concatenation spacing, single-quoted strings)
- **`DoctrineFormat`** — Doctrine (120-char lines, non-yoda conditions, null-last
  type ordering, blank lines before return/throw/yield)

#### Rule System

Eleven composable rules for structural transformations:

- `RemoveBom` — remove UTF-8 byte-order mark
- `NormalizeImports` — remove unused and sort `use` statements
- `NormalizeTypeOrder` — sort union/intersection types (configurable priority)
- `MergeParenBracket` — merge `])` onto the same line
- `MergeParenBrace` — merge closing paren and opening brace onto one line
- `NormalizeTrailingCommas` — add trailing commas on split lists, remove on single-line
- `RemoveTrailingBlankLines` — remove trailing blank lines from blocks
- `CollapseEmptyBody` — collapse empty class/function bodies to `{}`
- `ConvertToYodaConditions` — `$x === null` to `null === $x`
- `ConvertFromYodaConditions` — `null === $x` to `$x === null`
- `NormalizeMemberSpacing` — normalize blank lines between class members

#### Parse-As Substitutions

Token-class replacements applied during parsing — convert `array()` to `[]`,
`else if` to `elseif`, double-quoted strings to single-quoted, heredocs to
nowdocs, `and`/`or` to `&&`/`||`, remove closing PHP tags, and more.

### `diff` Command

New command to show a unified diff of source files vs. their styled versions:

```
./vendor/bin/php-styler diff
```

#### Parallel Execution

The `apply`, `check`, and `diff` commands now accept `--workers=N` (or `auto`)
to process files in parallel using multiple child processes via `proc_open`.
This requires no additional PHP extensions and works on both Linux and Windows.
With `--workers=auto` on a 12-core machine, `check` runs ~4x faster on ~1000
files.

#### Docblock Parsing

Basic docblock structure is now parsed, enabling future rules that operate on
docblock content.

### Improvements

#### Comment Preservation

The old AST-based approach could lose or misplace comments in several contexts:
inside argument lists, at the end of switch cases, on concatenation lines, and
as the sole content of blocks. The new token-based parser preserves all comments
faithfully.

#### Interpolated Strings

The old parser reconstructed double-quoted strings from AST nodes, converting
literal newlines to `\n` escape sequences. The new parser preserves the original
string content, so heredocs and interpolated strings render as written.

#### End-of-Line Comments

End-of-line comments now stay on their original lines rather than being shifted
to the next line.

#### Vertical Spacing

PHP-Styler now preserves up to one blank line between statements from the
original source. The old version always compressed all vertical spacing.

#### Line Splitting

The split priority system has been refined. Priorities are now:

1. Attributes
2. Arrow functions (`fn() =>`)
3. Commas
4. Loose operators (`||`, `or`, `??`, ternary)
5. Tight operators (`&&`, `and`, `.`)
6. Fluent calls (`->`, `?->`, `::`)
7. `for` semicolons

#### Always-On Normalizations

Several normalizations are now always applied regardless of format:

- Control structures always receive braces
- `exit`/`die` and non-anonymous `new` always receive parentheses
- Empty parentheses removed from anonymous classes and attributes
- Leading backslashes removed from imports
- `!=` always used instead of `<>`
- Long types converted to short (`boolean` → `bool`, `integer` → `int`, etc.)
- Native function names lowercased
- `use` imports, class constants, class properties, trait uses, and attributes
  always expanded to one-per-line

## 0.16.0

Previously, PHP-Styler converted `else if` to `elseif` as part of
the _Printer_ operations on parsed _Node_ objects. Now, it converts them as
part of a custom _Parser_ pre-processing step by modifying the original code
PHP tokens themselves. Doing so required a minor change to the testing of
typehints and `declare` values.

Also renamed the default config file from `resources/php-styler.dist.php` to
`resources/php-styler.php`.

## 0.15.0

- Make line control more explicit.

    - Remove Printable::$hasAttribute, $hasComment, $isFirst, hasAttribute(),
      hasComment(), and isFirst().

    - Remove Styler::$atFirstInBody, $hadComment, $hadAttribute,
      forceSingleNewline(), maybeDoubleNewline(), and rtrim().

    - The Line object now tracks if a margin above or below is advised for
      addition, and if a margin above or below is allowed.

    - The Styler methods now specify margin additions and allowances on the
      current Line object.

- Protect various Styler methods that were mistakenly public.

- Add method Styler::blankLine() to create new Line instances.

- Rename Line::newline() to Line::blankLine().

- Styler::newline() now applies one line of margin above and below auto-split
  lines, subject to margin allowances; updated tests to reflect this
  expectation.

- Fix a logic-breaking bug where final `else` gets lost after `else if`
  (refs #4).

## 0.14.0

- Can now `apply` styling to arbitrary paths by passing file and directory
  names at the command line.

## 0.13.0

- Force visibility on class members

- Rename Property to ClassProperty

- Style ClassMethod separately from Function

## 0.12.0

- Make heredoc and nowdoc expansive in args and arrays

- Comments now track what kind of Node they are on

## 0.11.0

- Improve presentation of inline comments.

- Rename Styler::functionBodyClipWhen() to functionBodyCondenseWhen().

- Rename Styler::maybeNewline() to maybeDoubleNewline().

- In Styler, replace clip+newline idiom with forceSingleNewline() method.

## 0.10.1

Fixes a logic-breaking bug with inline docblock comments.

Previously, this source code ...

```php
// set callbacks
$foo =
    /** @param array<array-key, string> $bar */
    function (array $bar) : string {
        return baz($bar);
    };
```

... would be presented as ...

```php
// set callbacks$foo =

/** @param array<array-key, string> $bar */
function (array $bar) : string {
    return baz($bar);
};
```

... thereby breaking the code. With this fix, it is presented as ...

```php
// set callbacks
$foo =

/** @param array<array-key, string> $bar */
function (array $bar) : string {
    return baz($bar);
};
```

... which corrects the logic-breaking bug, though the presentation leaves something to be desired.

## 0.10.0

- Inline comments, including end-of-line comments, are now presented with greater fidelity to the original code.

- Other internal QA tooling changes and additions.

## 0.9.0

- Fix testing on Windows, with related Github workflow changes.

- Add `check` command, to see if any files need styling.

## 0.8.0

- Fix #4 (`else if` now presented as `elseif`)

- Rename `Styler::lastSeparatorChar()` to `lastSeparator()`

- Add methods `Styler::lastArgSeparator()`, `lastArraySeparator()`, `lastParamSeparator()`, `lastMatchSeparator()` to allow for different last-item-separators on different constructs.

- Updated docs & tests

## 0.7.0

- Add Styler::lastSeparatorChar() to specify comma (or no comma) on last item of split list.

- Fix `apply` command to honor the `--force` option again.

- Floats, integers, single-quoted strings, and non-interpolated double-quoted strings now display their original raw value, not a reconstructed value.

- A file that starts with a `return` now has the return on the same line as the opening `<?php` tag.

- Imports now get a blank line between `use` statements of different types; this means groups of `use`, `use const`, and `use function` will be visually separate from each other, though the _Styler_ will not regroup or rearrange them.

- Standalone `const` statements are now grouped together instead of getting a blank line between them; class constants still have the blank line.

- Fix name in help output.

- Handle class constants separately from non-class constants.

- Add Styler::functionBodyClipWhen().

- Change how operators get modified; was setOperators(), now modOperators().

## 0.6.0

- Modify cache sytem:

    - Use the filemetime on the cache file instead of on the config file.

    - Add Cache::$config parameter to specify cache file location.

- Consolidate open-brace and end-brace styling logic to their own methods.

- Refactor Visitor.php to put enter/leave logic in separate methods.

- Remove escaping on single-quoted strings.

- Remove escaping on non-interpolation double-quoted strings.

- Remove escaping on non-interpolation heredoc strings.

- Second and subsequent parameters with attributes are now newline-separated.

- Add basic customization document.

## 0.5.0

- Re-enable caching.

    - Config param `cache` is removed; remove it from your config file.

    - Instead, caching uses the filemtime of the config file as the cache time.

- Introduce package-specific exception class.

- Clip condition and append-string are now customizable.

## 0.4.0

- Moved spacing classes to main namespace.

- Use class names, not other strings, for nesting identifiers.

- A single array argument now nestles up with parentheses.

- Improved fluency on statics, and initial fluent property is not split.

- Consolidate types of splits.

- Clip newline above attributes.

- Mark expansives within arrays.

- Comments in arguments make arguments expansive.

- Consolidate attribute arguments into general arguments.

- Split arrow functions at `=>`.

- `new` is no longer expansive.

- Address some addcslashes() handling of newlines when escaping strings.

## 0.3.0

- Complete rewrite of code reassembly process using a Line object that splits into sub-Line objects, and applies splits to each Line independently.

- Improved expansiveness handling.

- Split rules now operate on a shared generic level rather than separate independent levels.

- Styler sets default operators in constructor now; no need to call parent::setOperator() in extended Styler classes.

- Something of a performance reduction (runs about 25% slower and uses about 25% more memory). When running PHP-Styler against itself:

    - 0.2.0 styled 125 files in 1.234 seconds (0.0099 seconds/file, 19.31 MB peak memory usage),

    - 0.3.0 this release styles 107 files in 1.308 seconds (0.0122 seconds/file, 23.61 MB peak memory usage).

## 0.2.0

- Roughly 8x speed improvement from removing `php -l` linting in favor of PHP-Parser linting.

- Cache is now ignored, though cache config remains.

- Substantial improvements to line splitting and configurability of operators.

- Still some problems with splitting when there are intervening unsplittable lines.

## 0.1.0

Initial release.

