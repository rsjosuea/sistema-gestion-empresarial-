<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AbonosCpp extends Model
{
    protected $table = 'abonoscpp';

    protected $fillable = ['cuenta_por_pagar_id', 'monto', 'fecha', 'metodo_pago', 'notas'];

    public function cuentaPorPagar()
    {
        return $this->belongsTo(CuentasPorPagar::class, 'cuenta_por_pagar_id', 'id');
    }
}