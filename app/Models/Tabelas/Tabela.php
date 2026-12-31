<?php

namespace App\Models\Tabelas;

use DomainException;
use Illuminate\Support\Facades\DB;

trait Tabela
{
    public const string CREATED_AT = 'criado_em';
    public const string UPDATED_AT = 'atualizado_em';

    public function checkTransaction(): void
    {
        if (DB::transactionLevel() === 0) {
            throw new DomainException(__("Obrigatório uso de DB::transaction.")); // TODO
        }
    }
}
