<?php

namespace App\Rules;

class EmailRule
{
    public function __construct(
        private VarCharRule $varchar
    ) {
    }

    public function rules(bool $unique = false): array
    {
        $uniqueRule = [];
        if ($unique) {
            $uniqueRule[] = 'unique:usuarios,email';
        }

        return [
            ...$this->varchar->rules(),
            'email:strict,spoof,dns',
            ...$uniqueRule
        ];
    }
}
