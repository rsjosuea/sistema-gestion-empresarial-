<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'direccion',
        'telefono',
    ];

    public function ventas()
    {
        return $this->hasMany(Venta::class);
    }

    public function cuentasPorCobrar()
    {
        return $this->hasMany(CuentasPorCobrar::class);
    }

    public function proformas()
    {
        return $this->hasMany(Proforma::class);
    }
}