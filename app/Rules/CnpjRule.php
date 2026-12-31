<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;
use function strlen;
use function ord;

class CnpjRule implements ValidationRule
{
    public const int MIN = 14;
    public const int MAX = 18;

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
            $fail('The :attribute must be a valid CNPJ.'); // TODO
        }
    }

    public function normalizar(string $cnpj): string
    {
        return preg_replace('/[^A-Z0-9]/', '', strtoupper($cnpj));
    }

    public function isValido(string $cnpjInput): bool
    {
        $cnpj = $this->normalizar($cnpjInput);

        if (strlen($cnpj) !== self::MIN) {
            return false;
        }

        if (! preg_match('/^[A-Z0-9]{12}\d{2}$/', $cnpj)) {
            return false;
        }

        if (preg_match('/^(.)\1{13}$/', $cnpj)) {
            return false;
        }

        $pesos = [6, 5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];

        foreach ([12, 13] as $tamanho) {
            $inicio = 13 - $tamanho;
            $soma = 0;

            for ($i = 0; $i < $tamanho; $i++) {
                $valor = ord($cnpj[$i]) - 48;
                $soma += $valor * $pesos[$inicio + $i];
            }

            $resto = $soma % 11;
            $dv = $resto < 2 ? 0 : 11 - $resto;

            if ((int) $cnpj[$tamanho] !== $dv) {
                return false;
            }
        }

        return true;
    }
}
