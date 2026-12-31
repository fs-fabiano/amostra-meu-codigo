<?php

namespace App\Rules;

class DateTimeRule
{
    public function rules(): array
    {
        return [
            'nullable',
            'date',
            'date_format:Y-m-d H:i:s'
        ];
    }
}
