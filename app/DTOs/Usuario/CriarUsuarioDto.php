<?php

namespace App\DTOs\Usuario;

use App\DTOs\Dto;
use Carbon\Carbon;

readonly class CriarUsuarioDto extends Dto
{
    public function __construct(
        public string $nome,
        public string $email,
        public string $cpfCnpj,
        public ?Carbon $dataNascimento,
        public string $senha
    ) {
    }
}
