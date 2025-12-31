<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CuentasPorCobrar extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'fecha',
        'monto',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
}