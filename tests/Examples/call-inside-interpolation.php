<?php
function f()
{
    $script .= "
    if (!\$this->isColumnModified({$this->builder->getColumnConstant($col)})) {
        \$this->{$this->getColumnSetter('version_created_at_column')}(time());
    }";

    $code = <<<PHP
        {$this->generateMatchMethod($firstArgumentValue, $secondArgumentValue, [$third, $fourth])}
        PHP;
}
