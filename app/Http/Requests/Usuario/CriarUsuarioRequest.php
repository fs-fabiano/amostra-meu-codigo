<?php

namespace App\Http\Requests\Usuario;

use App\DTOs\Usuario\CriarUsuarioDto;
use App\Http\Requests\Requisicao;
use App\Rules\CnpjRule;
use App\Rules\CpfCnpjRule;
use App\Rules\CpfRule;
use App\Rules\DateRule;
use App\Rules\EmailRule;
use App\Rules\SenhaRule;
use Carbon\Carbon;
use Illuminate\Contracts\Validation\ValidationRule;
use App\Rules\VarCharRule;

class CriarUsuarioRequest extends Requisicao
{
    public function __construct(
        private VarCharRule $varchar,
        private EmailRule $email,
        private CpfRule $cpf,
        private CnpjRule $cnpj,
        private CpfCnpjRule $cpfCnpj,
        private DateRule $date,
        private SenhaRule $senha
    ) {
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nome' => [ 'required', ...$this->varchar->rules() ],
            'email' => [ 'required', ...$this->email->rules(true) ],
            'cpf_cnpj' => [ 'required', ...$this->cpfCnpj->rules(), $this->cpfCnpj ],
            'data_nascimento' => $this->date->rules(),
            'senha' => [ 'required', 'confirmed:senha_confirmacao', ...$this->senha->rules() ],
            'senha_confirmacao' => [ 'required', ...$this->senha->rules() ],
        ];
    }

    public function toDto(): CriarUsuarioDto
    {
        $dados = $this->validated();

        $cpfCnpjNormalizado = '';
        if ($this->cpf->isValido($dados['cpf_cnpj'])) {
            $cpfCnpjNormalizado = $this->cpf->normalizar($dados['cpf_cnpj']);
        } else if ($this->cnpj->isValido($dados['cpf_cnpj'])) {
            $cpfCnpjNormalizado = $this->cnpj->normalizar($dados['cpf_cnpj']);
        }

        return new CriarUsuarioDto(
            $dados['nome'],
            $dados['email'],
            $cpfCnpjNormalizado,
            $dados['data_nascimento'] !== null ? new Carbon($dados['data_nascimento']) : null,
            $dados['senha']
        );
    }
}
