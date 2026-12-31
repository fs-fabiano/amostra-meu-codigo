<?php

namespace App\Http\Requests;

use App\DTOs\Dto;
use Illuminate\Foundation\Http\FormRequest;

abstract class Requisicao extends FormRequest
{
    abstract public function toDto(): Dto;
}
