<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CuentasPorPagar extends Model
{
    use HasFactory;

    protected $table = 'cuentas_por_pagar';

    protected $fillable = [
        'compra_id',
        'proveedor_id',
        'monto_total',
        'saldo_pendiente',
    ];

    protected $casts = [
        'monto_total' => 'decimal:2',
        'saldo_pendiente' => 'decimal:2',
    ];

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class);
    }

    public function abonos()
    {
        return $this->hasMany(AbonosCpp::class, 'cuenta_por_pagar_id', 'id');
    }

    public function compra()
    {
        return $this->belongsTo(Compra::class, 'compra_id', 'id');
    }
}
