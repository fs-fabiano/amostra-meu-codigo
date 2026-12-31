<?php

namespace App\Models\Tabelas;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\DTOs\Usuario\CriarUsuarioDto;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;

class Usuario extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use Tabela, HasApiTokens, /*HasFactory,*/ Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'nome' => 'string',
            'email' => 'string',
            'documento' => 'string',
            'data_nascimento' => 'date',
            'email_verified_at' => 'datetime',
            'senha' => 'hashed',
            'remember_token' => 'string',
            'criado_em' => 'datetime',
            'atualizado_em' => 'datetime',
        ];
    }

    public function novo(CriarUsuarioDto $dto): self
    {
        $this->checkTransaction();

        $usuario = new self();
        $usuario->nome = $dto->nome;
        $usuario->email = $dto->email;
        $usuario->documento = $dto->cpfCnpj;
        $usuario->data_nascimento = $dto->dataNascimento;
        $usuario->senha = Hash::make($dto->senha);

        $usuario->save();

        return $usuario;
    }
}
