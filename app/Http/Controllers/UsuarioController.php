<?php

namespace App\Http\Controllers;

use App\Actions\Usuario\CriarUsuarioAction;
use App\Http\Requests\Usuario\CriarUsuarioRequest;
use Illuminate\Http\JsonResponse;

class UsuarioController extends Controller
{
    public function __construct(
        private CriarUsuarioAction $criarUsuarioAction
    ) {
    }

    public function criar(CriarUsuarioRequest $request): JsonResponse
    {
        $dto = $request->toDto();

        $viewModel = $this->criarUsuarioAction->criar($dto);

        return response()->json($viewModel->toArray());
    }
}
