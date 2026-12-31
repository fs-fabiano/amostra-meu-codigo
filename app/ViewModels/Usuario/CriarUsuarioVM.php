<?php

namespace App\ViewModels\Usuario;

use App\ViewModels\ViewModel;

class CriarUsuarioVM implements ViewModel
{
    public function __construct(
        public int $id,
    ) {
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
        ];
    }
}
