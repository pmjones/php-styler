<?php
declare(strict_types=1);

namespace PhpStyler\Format;

use PhpStyler\Rule\LineRule\ALineRule;
use PhpStyler\Rule\TokenRule\ATokenRule;
use PhpStyler\Token\AToken;

/**
 * @phpstan-type parse_as_array array<token_class_string, token_class_string>
 *
 * @phpstan-type token_class_string class-string<AToken>
 *
 * @phpstan-type styles_array array<token_class_string, style_args_array>
 *
 * @phpstan-type style_args_array array{
 *     spaceBefore?: ?bool,
 *     spaceAfter?: ?bool,
 *     lineBreakBefore?: ?bool,
 *     lineBreakAfter?: ?bool,
 *     blankLineBefore?: ?bool,
 *     blankLineAfter?: ?bool,
 *     case?: ?(callable(string): string),
 * }
 *
 * @phpstan-type rule_class_string class-string<ATokenRule|ALineRule>
 *
 * @phpstan-type rule_args array<string, mixed>
 *
 * @phpstan-type rules_array array<rule_class_string, rule_args>
 *
 * @phpstan-type annotation_scopes_array array<string, list<'same_line'|'next_line'>>
 */
abstract class AFormat
{
    public string $eol = "\n";

    public int $lineLen = 84;

    public int $indentLen = 4;

    public bool $indentTab = false;

    /** @var parse_as_array */
    public array $parseAs = [];

    /** @var styles_array */
    public array $styles = [];

    /** @var rules_array */
    public array $rules = [];

    /**
     * Annotations that a tool applies to one line of code, each with its
     * scopes: 'same_line' for the line of code it ends, and 'next_line' for
     * the line after it when it is on a line of its own. PHP-Styler keeps
     * each line in scope whole.
     *
     * @var annotation_scopes_array
     */
    public array $annotationScopes = [
        '@phpstan-ignore' => ['same_line', 'next_line'],
        '@phpstan-ignore-line' => ['same_line'],
        '@phpstan-ignore-next-line' => ['next_line'],
        '@codeCoverageIgnore' => ['same_line'],
        '@codingStandardsIgnoreLine' => ['same_line', 'next_line'],
        'phpcs:ignore' => ['same_line', 'next_line'],
    ];
}
