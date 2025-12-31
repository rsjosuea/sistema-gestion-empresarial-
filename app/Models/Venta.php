<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Venta extends Model
{
    protected $fillable = [
        'fecha_hora', 'tipo_pago', 'tienda_id', 'cliente_id', 'comprobante_id',
        'numero_comprobante', 'impuesto', 'total', 'estado', 'user_id'
    ];

    protected $casts = [
        'fecha_hora' => 'datetime',
        'tienda_id' => 'integer',
    ];

    protected $appends = ['monto_pagado']; // atributo calculado dinámicamente

    protected static function booted()
    {
        static::updated(function ($venta) {
            $venta->recalcularTotal();
        });
    }

    // Relaciones
    public function detalles()
    {
        return $this->hasMany(DetalleVenta::class);
    }

    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'detalle_ventas', 'venta_id', 'producto_id')
                    ->withPivot('cantidad', 'precio_venta', 'impuesto', 'descuento')
                    ->withTimestamps();
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function tienda()
    {
        return $this->belongsTo(Tienda::class);
    }

    public function comprobante()
    {
        return $this->belongsTo(Comprobante::class);
    }

    public function cuentasPorCobrar()
    {
        return $this->hasMany(CuentasPorCobrar::class);
    }

    public function ingresos()
    {
        return $this->hasMany(Ingreso::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Atributo calculado: monto pagado
    public function getMontoPagadoAttribute()
    {
        return $this->ingresos()->sum('monto');
    }

    // Recalcula total e impuesto de la venta
    public function recalcularTotal()
    {
        $total = 0;
        $impuestoTotal = 0;

        foreach ($this->detalles as $detalle) {
            $taxData = \App\Services\TaxService::calculateProductTax($detalle->precio_venta, $detalle->cantidad);
            $total += $taxData['total'] - ($detalle->descuento ?? 0);
            $impuestoTotal += $taxData['tax'];
        }

        $this->update([
            'impuesto' => $impuestoTotal,
            'total' => $total,
        ]);

        // Actualizar saldo de cuentas por cobrar si es crédito
        if ($this->tipo_pago === 'credito') {
            $cuenta = CuentasPorCobrar::where('venta_id', $this->id)->first();
            if ($cuenta) {
                $cuenta->update([
                    'saldo_pendiente' => max(0, $total - $this->monto_pagado),
                ]);
            }
        }
    }
}
