<?php

namespace App\Rules;

use Illuminate\Validation\Rules\Password;

class SenhaRule
{
    public function __construct(
        private VarCharRule $varchar
    ) {
    }

    public function rules(): array
    {
        return [
            ...$this->varchar->rules(12),
            Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
        ];
    }
}
