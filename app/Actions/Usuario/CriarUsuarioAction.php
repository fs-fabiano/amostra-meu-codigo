<?php

namespace App\Actions\Usuario;

use App\Actions\Action;
use App\DTOs\Usuario\CriarUsuarioDto;
use App\Models\Tabelas\Usuario;
use App\ViewModels\Usuario\CriarUsuarioVM;
use Illuminate\Support\Facades\DB;

class CriarUsuarioAction extends Action
{
    public function __construct(
        private Usuario $usuarioModel,
    ) {
    }

    public function criar(CriarUsuarioDto $dto): CriarUsuarioVM
    {
        $usuario = DB::transaction(function() use ($dto) {
            $usuario = $this->usuarioModel->novo($dto);

            return $usuario;
        });

        return new CriarUsuarioVM($usuario->id);
    }
}
