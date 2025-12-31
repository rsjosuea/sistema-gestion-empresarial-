<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    protected $fillable = [
        'proveedor_id',
        'fecha_hora',
        'numero_comprobante',
        'tipo_pago',
        'tienda_id',
        'impuesto',
        'total'
    ];

    // Reemplaza $dates por $casts
    protected $casts = [
        'fecha_hora' => 'datetime',
    ];

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class);
    }

    public function tienda()
    {
        return $this->belongsTo(Tienda::class);
    }

    public function detalles()
    {
        return $this->hasMany(DetalleCompra::class);
    }

    public function cuentasPorPagar()
    {
        return $this->hasOne(CuentasPorPagar::class, 'compra_id', 'id');
    }

    public function egresos()
    {
        return $this->hasMany(Egreso::class);
    }
}

