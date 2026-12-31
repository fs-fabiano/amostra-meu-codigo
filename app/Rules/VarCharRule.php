<?php

namespace App\Rules;

class VarCharRule
{
    public function rules(int $min = 0, int $max = 255): array
    {
        return [
            'nullable',
            'string',
            "min:{$min}",
            "max:{$max}",
        ];
    }
}
