<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Historico extends Model
{
    use HasFactory;

    // Autoriza o salvamento automático dessas informações
    protected $fillable = ['user_id', 'moeda_origem', 'moeda_destino', 'valor_compra', 'valor_venda'];
}