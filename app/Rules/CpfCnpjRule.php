<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class CpfCnpjRule implements ValidationRule
{
    public function __construct(
        private VarCharRule $varchar
    ) {
    }

    public function rules(): array
    {
        return $this->varchar->rules(CpfRule::MIN, CnpjRule::MAX);
    }

    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $cpfRule = new CpfRule($this->varchar);
        $cnpjRule = new CnpjRule($this->varchar);

        $isValido = $cpfRule->isValido($value) || $cnpjRule->isValido($value);

        if (! $isValido) {
            $fail('The :attribute must be a valid CPF or CNPJ.'); // TODO
        }
    }
}
