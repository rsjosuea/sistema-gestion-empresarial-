<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ingreso extends Model
{
    protected $fillable = ['fecha', 'tipo', 'concepto', 'monto', 'venta_id'];

    public function venta() { return $this->belongsTo(Venta::class); }

    protected $casts = [
        'fecha' => 'datetime',
    ];
}