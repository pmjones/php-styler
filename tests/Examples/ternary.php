<?php
$a ?: $b;
$a ? $b : $c;

// ternary vs member operator
$veryLongVariableName = $veryLongVariableName2 instanceof VeryLongClassName
    ? clone $veryLongVariableName2
    : $veryLongVariableName2->getResponse();

// ternary vs member operator
$foo = str_starts_with($veryLongVariableName, '.')
    ? $this->relative($name, $this->dirname(end($this->names)))
    : $veryLongVariableName;

// ternary vs arguments
$veryLongVariableName['selected'] = is_array($selected)
    ? in_array($veryLongVariableName['value'], $selected)
    : $veryLongVariableName['value'] == $selected;

// ternary vs arguments
$veryLongVariableName = is_array($veryLongVariableName)
    ? $veryLongVariableName[key($veryLongVariableName)]
    : $veryLongVariableName;

// ternary in new
$useTraitAs = new P\UseTraitAs(
    $node->trait ? $this->name($node->trait) : null,
    $this->name($node->method),
    $node->newModifier,
    $node->newName ? $this->name($node->newName) : null,
);

// short ternary in new
$useTraitAs = new P\UseTraitAs(
    $node->trait ?: $this->name($node->trait),
    $this->name($node->method),
    $node->newModifier,
    $node->newName ?: $this->name($node->newName),
);

// ternary in method
$useTraitAs = $this->veryLongFunctionName(
    $node->trait ? $this->name($node->trait) : null,
    $this->name($node->method),
    $node->newModifier,
    $node->newName ? $this->name($node->newName) : null,
);

// short ternary in func
$useTraitAs = $this->veryLongFunctionName(
    $node->trait ?: $this->name($node->trait),
    $this->name($node->method),
    $node->newModifier,
    $node->newName ?: $this->name($node->newName),
);

// ternary embedded in argument with boolean
$sourceDirs = explode(
    '/',
    isset($basePath[0]) && '/' === $basePath[0] ? substr($basePath, 1) : $basePath,
);

if (true) {
    if (true) {
        return implode(
            '',
            [
                $flags & Stmt\Class_::MODIFIER_FINAL ? 'final ' : '',
                $flags & Stmt\Class_::MODIFIER_ABSTRACT ? 'abstract ' : '',
                $flags & Stmt\Class_::MODIFIER_PUBLIC ? 'public ' : '',
                $flags & Stmt\Class_::MODIFIER_PROTECTED ? 'protected ' : '',
                $flags & Stmt\Class_::MODIFIER_PRIVATE ? 'private ' : '',
                $flags & Stmt\Class_::MODIFIER_STATIC ? 'static ' : '',
                $flags & Stmt\Class_::MODIFIER_READONLY ? 'readonly ' : '',
            ],
        );
    }
}

if (true) {
    if (true) {
        return implode(
            '',
            [
                $flags & Stmt\Class_::MODIFIER_FINAL ?: 'final ',
                $flags & Stmt\Class_::MODIFIER_ABSTRACT ?: 'abstract ',
                $flags & Stmt\Class_::MODIFIER_PUBLIC ?: 'public ',
                $flags & Stmt\Class_::MODIFIER_PROTECTED ?: 'protected ',
                $flags & Stmt\Class_::MODIFIER_PRIVATE ?: 'private ',
                $flags & Stmt\Class_::MODIFIER_STATIC ?: 'static ',
                $flags & Stmt\Class_::MODIFIER_READONLY ?: 'readonly ',
            ],
        );
    }
}

// embedded assignments looks off
$newPath = ! isset($path[0])
    || '/' === $path[0]
    || false !== ($colonPos = strpos($path, ':'))
        && ($colonPos < ($slashPos = strpos($path, '/')) || false === $slashPos)
    ? "./{$path}"
    : $path;

// fix by extracting the assignments
$colonPos = strpos($path, ':');
$slashPos = strpos($path, '/');

$cond = ! isset($path[0])
    || '/' === $path[0]
    || false !== $colonPos && $colonPos < $slashPos
    || false === $slashPos;

$path = $cond ? "./{$path}" : $path;

// split ternary before concat
if (true) {
    if (true) {
        $uri = $queryString !== ''
            ? $endpoint->getUri() . $uriGlue . $queryString
            : $endpoint->getUri();
    }
}

// arrow function in the true branch
$handler = $cond ? fn () => 1 : null;
$handler = $cond ? static fn () : int => 1 : fn () : int => 2;
$handler = $cond ? fn () => fn () => 1 : null;
foo($cond ? fn ($x) => $x : null, $y);

// long arrow function in the true branch splits at the ternary first
$veryLongVariableName = $someVeryLongConditionName
    ? fn (VeryLongClassName $item) : string => $item->getVeryLongPropertyName()
    : null;

// too-long arrow function in the true branch splits at the arrow too
$veryLongVariableName = $someVeryLongConditionName
    ? fn (VeryLongClassName $item) : string
        => $item->getVeryLongPropertyName() . $item->getAnotherLongPropertyName()
    : null;

// long arrow function in the false branch splits at the ternary first
$veryLongVariableName = $someVeryLongConditionName
    ? null
    : fn (VeryLongClassName $item) : string => $item->getVeryLongPropertyName();

// too-long arrow function in the false branch splits at the arrow too
$veryLongVariableName = $someVeryLongConditionName
    ? null
    : fn (VeryLongClassName $item) : string
        => $item->getVeryLongPropertyName() . $item->getAnotherLongPropertyName();

// ternary in an arrow function body stays with the arrow function
$veryLongVariableName = $someVeryLongConditionName
    ? null
    : fn (VeryLongClassName $item) : string
        => $item->isSomething() ? $item->getVeryLongPropertyName() : null;

// too-long nested arrow functions in a ternary split at the ternary first
$veryLongVariableName = $someVeryLongConditionName
    ? fn (VeryLongClassName $item) : Closure
        => fn ()
            => $item->getVeryLongPropertyName() . $item->getAnotherLongPropertyName()
    : null;

// long arrow function after elvis splits at the elvis first
$veryLongVariableName = $someVeryLongConditionName
    ?: fn (VeryLongClassName $item) : string => $item->getVeryLongPropertyName();

// long ternary in an arrow function splits at the arrow first
$veryLongVariableName = fn (VeryLongClassName $item) : string
    => $item->isSomething() ? $item->getVeryLongPropertyName() : null;

// arrow function after an arrow function in a ternary
$handler = $cond ? null : fn () => $x;

$veryLongVariableName = fn (VeryLongClassName $item) : string
    => $item->isSomething() ? $item->getVeryLongPropertyName() : null;

// chained elvis stays flat
$veryLongVariableName = $a['veryLongKeyName'] <=> $b['veryLongKeyName']
    ?: $a['anotherLongKeyName'] <=> $b['anotherLongKeyName']
    ?: $a['yetAnotherKeyName'] <=> $b['yetAnotherKeyName'];

// chained elvis in an arrow function body stays flat
usort(
    $sorted,
    fn ($a, $b)
        => $a['veryLongKeyName'] <=> $b['veryLongKeyName']
            ?: $a['anotherLongKeyName'] <=> $b['anotherLongKeyName']
            ?: $a['yetAnotherKeyName'] <=> $b['yetAnotherKeyName'],
);

// static var initializer with ternary (AStatementNesting regression)
function staticVarWithTernary()
{
    static $x = $cond ? 1 : 2;
    echo $x;
}
