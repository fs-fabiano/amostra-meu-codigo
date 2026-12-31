<?php

namespace App\Rules;

class DateRule
{
    public function rules(): array
    {
        return [
            'nullable',
            'date',
            'date_format:Y-m-d'
        ];
    }
}
