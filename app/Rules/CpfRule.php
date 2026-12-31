<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;
use function strlen;

class CpfRule implements ValidationRule
{
    public const int MIN = 11;
    public const int MAX = 14;

    public function __construct(
        private VarCharRule $varchar
    ) {
    }

    public function rules(): array
    {
        return $this->varchar->rules(self::MIN, self::MAX);
    }

    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $isValido = $this->isValido($value);

        if (! $isValido) {
            $fail('The :attribute must be a valid CPF.'); // TODO
        }
    }

    public function normalizar(string $cpf): string
    {
        return preg_replace('/\D/', '', $cpf);
    }

    public function isValido(string $cpfInput): bool
    {
        $cpf = $this->normalizar($cpfInput);

        if (strlen($cpf) !== self::MIN) {
            return false;
        }

        if (preg_match('/^(\d)\1{10}$/', $cpf)) {
            return false;
        }

        $soma = 0;
        for ($i = 0, $peso = 10; $i < 9; $i++, $peso--) {
            $soma += (int) $cpf[$i] * $peso;
        }

        $resto = $soma % 11;
        $digito1 = ($resto < 2) ? 0 : 11 - $resto;

        if ((int) $cpf[9] !== $digito1) {
            return false;
        }

        $soma = 0;
        for ($i = 0, $peso = 11; $i < 10; $i++, $peso--) {
            $soma += (int) $cpf[$i] * $peso;
        }

        $resto = $soma % 11;
        $digito2 = ($resto < 2) ? 0 : 11 - $resto;

        return (int) $cpf[10] === $digito2;
    }
}
