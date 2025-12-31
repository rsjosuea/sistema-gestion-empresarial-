<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Venta extends Model
{
    protected $fillable = [
        'fecha_hora', 'tipo_pago', 'tienda_id', 'cliente_id', 'comprobante_id',
        'numero_comprobante', 'impuesto', 'total', 'monto_pagado', 'estado', 'user_id'
    ];

    protected $casts = [
        'fecha_hora' => 'datetime', // Esto asegura que fecha_hora sea tratado como Carbon
    ];

    protected static function booted()
    {
        static::updated(function ($venta) {
            // Si los productos cambian, recalcular el total
            if ($venta->wasChanged('productos')) {
                $venta->recalcularTotal();
            }
        });
    }

    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'venta_productos', 'venta_id', 'producto_id')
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

    // Método para recalcular el total
    public function recalcularTotal()
    {
        $taxRate = 0.16;
        $total = 0;
        $impuestoTotal = 0;

        foreach ($this->productos as $producto) {
            $subtotal = $producto->pivot->cantidad * $producto->pivot->precio_venta;
            $impuesto = $subtotal * $taxRate;
            $total += $subtotal + $impuesto;
            $impuestoTotal += $impuesto;
        }

        $this->update([
            'impuesto' => $impuestoTotal,
            'total' => $total,
        ]);

        // Actualizar saldo pendiente si es crédito
        if ($this->tipo_pago === 'credito') {
            $cuenta = CuentasPorCobrar::where('venta_id', $this->id)->first();
            if ($cuenta) {
                $cuenta->update([
                    'saldo_pendiente' => $total - $this->monto_pagado,
                ]);
            }
        }
    }
}