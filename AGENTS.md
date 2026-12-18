# AGENTS.md

## Project Overview

PHP code formatter that parses source into custom token objects, applies transformation rules, assembles tokens into lines, splits long lines, and renders the result. Uses PHP's native `PhpToken::tokenize()` internally.

## Key Commands

- `composer check` — tests, then PHPStan, then style check, in order (fails fast). **Run this to verify all changes.**
- `composer test` — PHPUnit tests only
- `composer analyze` — PHPStan static analysis only
- `composer cs-check` — check code style using this project's own formatter
- `composer cs-fix` — apply code style fixes
- `composer cs-preview` — show styled output without modifying files
- `composer test-coverage` — generate HTML coverage report to `tmp/coverage/`

## Gotchas

- Do not run `composer cs-fix` on in-flight code; fix style issues manually.
- New test files at the `tests/` top level must be added to `php-styler.php` or `composer cs-check` won't cover them.
- `src/Token/` has ~570 files — use grep/search, not directory listing.

## Architecture

### Pipeline

`Styler::__invoke(string $code): string` runs 7 stages:

1. **Lint** (`Linter`) — refuses code that the running PHP cannot parse (PHP's own parser, via `PhpToken::tokenize()` with `TOKEN_PARSE`), throwing an `Exception` with PHP's message and line; every later stage only sees valid PHP
2. **Parse** (`Parser`) — tokenizes PHP into `AToken` objects, tracking nesting and paren depth. It adds braces to a control structure's body when they are missing, except to an empty body (`if ($a);`) that no `else`, `elseif`, or `while` goes on from; modifier order and missing visibility are left to the `NormalizeModifierOrder` and `InsertPublicVisibility` rules. Token classes can detect abstract property hooks via nesting (`atNesting()`) and parsed-token inspection (`hasPrev()`, `getParsedAt()`), and reorder hook tokens at the closing brace (`swapParsedAt()`).
3. **TokenRules** — `ATokenRule` subclasses transform the token array (e.g., `NormalizeImports`, `NormalizeTypeOrder`)
4. **Assemble** (`Assembler`) — groups tokens into `Line` objects by indent level
5. **Split** (`Splitter`) — enforces line-length limits via prioritized split points; runs `normalizeIndents` twice (before and after expansion). Every pass that breaks a line asks `Line::mayBreakAt()` first, which refuses to break a source line in the scope of a tool's annotation (the format's `annotationScopes`, matched by `Docblock::coversSameLine()` / `coversNextLine()`)
6. **LineRules** — `ALineRule` subclasses transform lines (e.g., `MergeParenBrace`, `NormalizeMemberSpacing`)
7. **Render** — each `Line` renders its tokens to string with indentation

### Key Directories

- `src/Token/` — `AToken` subclasses in a flat directory (no subdirs, ~570 files: 528 concrete `T*` tokens, 45 `A*` interfaces/abstracts, and the `DocblockParsing` trait used by the 16 comment-token classes to share the `getDocblock()` method). Includes whitespace tokens, split-point markers (`TSplit` subclasses with priority), and marker interfaces for classification. Many of the simpler token classes inherit `AToken::parse()` without overriding — a dedicated `parse()` is only needed when the token has contextual dispatch logic beyond "add self and optional space-after."
- `src/Rule/` — 29 concrete rule implementations. TokenRules (24): `CollapseEmptyBody`, `ConvertFromYodaConditions`, `ConvertLongTypeNames`, `ConvertToShortArraySyntax`, `ConvertToShortListSyntax`, `ConvertToYodaConditions`, `ConvertVarToPublic`, `ExpandConstDeclarations`, `ExpandGroupedImports`, `ExpandPropertyDeclarations`, `InsertNewParens`, `InsertPublicVisibility`, `MergeParenBracket`, `NormalizeImports`, `NormalizeModifierOrder`, `NormalizeTrailingCommas`, `NormalizeTypeOrder`, `RemoveBom`, `RemoveEmptyAnonymousClassParens`, `RemoveEmptyAttributeParens`, `RemoveLanguageConstructParens`, `RemoveLeadingWhitespace`, `RemovePhpClosingTag`, `RemoveRepeatedSemicolons`. LineRules (5): `InsertBlankLinesAroundSplits`, `MergeParenBrace`, `NormalizeMemberOrder`, `NormalizeMemberSpacing`, `RemoveTrailingBlankLines`. Configured in Format classes as `[RuleClass::class => [args]]`.
- `src/Format/` — `AFormat` abstract class → `PlainFormat` (base with styles) → `DeclarationFormat` (opinionated defaults: next-line braces, lower keywords, default rules). Vendor formats in `src/Format/Vendor/` (`DoctrineFormat`, `Percs30Format`, `SymfonyFormat`).
- `src/Parallel/` — `WorkerPool` (spawns child processes via `proc_open` for parallel file processing) and `WorkerResult` (per-file result value object).
- `src/Command/` — CLI commands (`Apply`, `Check`, `ClearCache`, `Debug`, `Diff`, `Init`, `Preview`), most with a matching `*Options` class, plus an internal `Worker` command for parallel execution. Dispatched via `AutoShell\Console` from `bin/php-styler`. The `apply`, `check`, and `diff` commands accept `--workers=N` (or `auto`) to process files in parallel.

### Configuration

`php-styler.php` at project root returns a `Config` object specifying `files` and `format`. The `files` list explicitly enumerates which paths are style-checked — `src/`, `tests/Rule/`, `tests/Token/`, and individual top-level test files. `tests/Examples/`, `tests/Format/`, `tests/Command/`, `tests/Parallel/`, and some older top-level tests (such as `LineTest.php` and `ParserBranchesTest.php`) are not style-checked, and do not currently pass the check.

## Coding Conventions

- PHP 8.1+ required (`composer.json`), so `src/` must stay 8.1-compatible; tests for 8.4-only syntax carry `#[RequiresPhp('>=8.4')]`
- PSR-4 autoloading: `PhpStyler\` → `src/`
- 4-space indentation, LF line endings
- PHPStan level max (covers `src/` and `tests/`, excludes `tests/Examples/`)
- The project formats its own source code with its own tool
- CI runs on Linux and Windows, PHP 8.1 through 8.6 (`.github/workflows/ci.yml`)

## Testing

- PHPUnit 10.5 or 11 (`^10.5 || ^11.0`; PHP 8.1 gets 10.5), config in `phpunit.xml`, bootstrap in `phpunit.php`; `failOnDeprecation` is on, so a deprecation on any PHP version fails the suite
- Test namespace: `PhpStyler\` maps to `tests/` via autoload-dev
- Line coverage is at 100% and should stay there — the campaign behind the surviving `@codeCoverageIgnore` markers preferred real tests over annotations where possible; see `tests/Token/T*DefensiveTest.php`, `tests/ParserInvariantsTest.php`, and `tests/ParserResilienceTest.php` for the synthetic-state and invalid-input patterns used to exercise defensive branches.
- `tests/TestCase.php` — base class with a `$styler` (`DeclarationFormat` with all its default rules: a format's `rules:` argument adds to its rules, it does not replace them) and `assertPrint()` helper
- `tests/ExamplesTest.php` — data-driven from `tests/Examples/*.php`; verifies styling is idempotent. Uses `TestFormat`, whose only default rule is `InsertBlankLinesAroundSplits`, with 4 more (`MergeParenBracket`, `MergeParenBrace`, `NormalizeTrailingCommas`, `RemoveTrailingBlankLines`), not `DeclarationFormat`'s full rule set.
- `tests/Token/` — data-driven token parsing tests extending `TTestCase`; plus `T*DefensiveTest.php` standalone tests that manufacture pathological parser state to exercise invariant-violation paths.
- `tests/Rule/` — rule-specific tests with custom format; several include "resilience" tests that feed hand-built malformed token streams to verify rules don't crash on corrupt input from upstream rules.
- `tests/Format/` — format-level tests, including vendor format tests in `tests/Format/Vendor/` (Doctrine, Percs30, Symfony).
- `tests/ParserInvariantsTest.php` and `tests/ParserResilienceTest.php` — parser safety nets: the first synthesizes pathological stack states; the second feeds invalid PHP straight to the `Parser` (the `Styler` refuses it at the `Linter`), verifying the parser fails loud with a diagnosable message rather than producing silently-wrong output.
- The `Linter` uses the running PHP's grammar, so a test whose code needs newer syntax than PHP 8.1 calls `skipIfNewerSyntax()` from `tests/SkipsNewerSyntax.php`; PHP 8.4 and later run every case.

## Working in This Codebase

- Always run `composer check` before considering a change complete.
- To debug pipeline issues, start at `Styler::__invoke()` in `src/Styler.php` and trace into the relevant stage.
- When adding a new rule, create the class in `src/Rule/TokenRule/` or `src/Rule/LineRule/`, extending `ATokenRule` or `ALineRule`; add it to `DeclarationFormat::$rules` only if it should be on by default; create a test in `tests/Rule/`; and add a row to the rule table in `README-CUSTOM.md`.
- A rule passed to a format's constructor runs after the format's own rules. A rule that must run before them (such as `ConvertLongTypeNames`, ahead of `NormalizeImports` and `NormalizeTypeOrder`) goes at the front of the format's `$rules` property instead.
- Use `// @php-styler-expansive` in comments to force array/line expansion (used heavily in test data providers).

## Releases

- The maintainer cuts releases with producer (`pmjones/producer`); do not tag or create GitHub releases by hand.
- Producer needs a clean working tree, a `## X.Y.Z` section in `CHANGELOG.md` (it becomes the release notes), and the last commit to be one that touches `CHANGELOG.md`.
- Keep `CHANGELOG.md` entries terse: what changed and what to do about it, with the reasons left to commit messages; list new extender API by name in one bullet.

## Branching

- Development on `0.x`
- PRs target `0.x`
