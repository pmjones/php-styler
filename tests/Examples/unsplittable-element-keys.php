<?php

class Foo
{
    public function bar()
    {
        if ($a) {
            if ($b) {
                if ($c) {
                    if ($token instanceof SwitchUserToken) {
                        $context['impersonator_username'] = $originalToken->getUserIdentifier();

                        $context['not_normalizable_value_exceptions_here'][] = $exception;

                        $context[self::IMPERSONATOR_USERNAME_KEY] = $originalToken->getUserIdentifier();

                        $context[$keys['impersonator_username']] = $originalToken->getUserIdentifier();

                        $context["impersonator_{$username}_name"] = $originalToken->getUserIdentifier();

                        $context[$this->impersonatorUsername] = $originalToken->getUserIdentifier();

                        $this->someVeryLongPropertyName[
                            $firstKeyPart . $secondKeyPart
                        ] = $value;

                        $this->someVeryLongPropertyName[
                            $this->keyFor($firstKeyPart, $secondKey)
                        ] = $v;
                    }
                }
            }
        }
    }
}
