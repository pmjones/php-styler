<?php

$callback = $this->options['callback']
    ?? $this->defaultCallbackForEveryOtherCase
    ?? static function ($v) {
        return $v;
    };

$callback = $this->options['callback']
    ?? $this->defaultCallbackForEveryOtherCase
    ?? static function ($v) {
        return $v;
    }
    ?: $this->fallbackCallbackProviderForEveryOtherCases
        ->getFallback()
        ->getCallback();

$callback = $this->someCondition && $this->someOtherConditionXxxxxxxxxxx
    ? static function ($v) {
        return $v;
    }
    : $this->fallbackCallbackProviderForEveryOtherCaseOfThem
        ?? $this->defaultCallback;
