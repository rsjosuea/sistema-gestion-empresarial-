<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AbonoCxc extends Model
{
    protected $table = 'abonos_cxc'; // Nombre correcto

    protected $fillable = [
        'cuenta_por_cobrar_id',
        'monto',
        'fecha',
        'metodo_pago',
        'notas',
    ];

    public function cuentaPorCobrar()
    {
        return $this->belongsTo(CuentasPorCobrar::class, 'cuenta_por_cobrar_id');
    }
}