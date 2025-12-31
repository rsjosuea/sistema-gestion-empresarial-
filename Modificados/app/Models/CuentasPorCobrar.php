<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CuentasPorCobrar extends Model
{
    protected $table = 'cuentas_por_cobrar';

    protected $fillable = ['venta_id', 'cliente_id', 'fecha', 'saldo_pendiente'];

    
    public function venta()
    {
        return $this->belongsTo(Venta::class, 'venta_id');
    }
    public function cliente() { return $this->belongsTo(Cliente::class); }
    public function abonos() { return $this->hasMany(AbonosCxc::class, 'cuenta_por_cobrar_id'); }

    protected $casts = [
        'fecha' => 'datetime',
    ];
}