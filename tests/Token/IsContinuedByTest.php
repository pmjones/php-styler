<?php
declare(strict_types=1);

namespace PhpStyler\Token;

use PhpToken;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class IsContinuedByTest extends TestCase
{
    /** @return array<string, array{0: class-string<AToken>, 1: ?string, 2: bool}> */
    public static function provide() : array
    {
        return [
            'if by else' => [TIf::class, 'else', true],
            'if by elseif' => [TIf::class, 'elseif', true],
            'if by other' => [TIf::class, '$a', false],
            'if by nothing' => [TIf::class, null, false],
            'elseif by else' => [TElseif::class, 'else', true],
            'elseif by elseif' => [TElseif::class, 'elseif', true],
            'elseif by other' => [TElseif::class, 'if', false],
            'else' => [TElse::class, 'else', false],
            'try' => [TTry::class, null, true],
            'catch by catch' => [TCatch::class, 'catch', true],
            'catch by finally' => [TCatch::class, 'finally', true],
            'catch by other' => [TCatch::class, 'try', false],
            'do' => [TDo::class, null, true],
            'while' => [TWhile::class, 'while', false],
            'for' => [TFor::class, 'else', false],
            'foreach' => [TForeach::class, 'else', false],
            'declare' => [TDeclare::class, 'else', false],
            'switch' => [TSwitch::class, 'case', false],
        ];
    }

    /** @param class-string<AToken> $class */
    #[DataProvider('provide')]
    public function test(string $class, ?string $next, bool $expect) : void
    {
        $token = $next === null ? null : PhpToken::tokenize("<?php {$next}")[1];
        $this->assertSame($expect, $class::isContinuedBy($token));
    }
}
