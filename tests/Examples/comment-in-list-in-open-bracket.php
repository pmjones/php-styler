<?php

$classTypeResult = $this->ruleLevelHelper
    ->findTypeToCheck(
        $scope,
        $node->class,
        '', // We don't care about the error message
        static function (Type $type) use ($constantName) : bool {
            return $type->canAccessConstants()->yes()
                && $type->hasConstant($constantName)->yes();
        },
    );
