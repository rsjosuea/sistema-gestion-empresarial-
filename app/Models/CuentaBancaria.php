<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CuentaBancaria extends Model
{
    protected $table = 'cuentas_bancarias';

    protected $fillable = [
        'nombre_banco',
        'numero_cuenta',
        'tipo_cuenta',
        'saldo_actual',
        'saldo_efectivo',
        'saldo_ach',
        'saldo_yappy',
        'moneda',
        'metodo_pago',
        'deposito_efectivo',
        'ach',
        'yapy',
    ];

    public function movimientos()
    {
        return $this->hasMany(MovimientoBancario::class);
    }

    // Función que devuelve el saldo actualizado
    public function saldoDisponible()
    {
        return $this->saldo_efectivo + $this->saldo_ach + $this->saldo_yappy;
    }
}
