<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Compra extends Model
{
    use HasFactory;

    protected $casts = [
        'fecha_hora' => 'datetime',
    ];

    protected $fillable = [
        'fecha_hora',
        'impuesto',
        'numero_comprobante',
        'total',
        'estado',
        'tipo_pago',
        'comprobante_id',
        'proveedor_id',
        'tienda_id',
        'egreso_id',
        'cuentas_por_pagar_id', // Mantengo esto por si usas una cuenta principal, pero no es necesario con hasMany
    ];

    public function comprobante(): BelongsTo
    {
        return $this->belongsTo(Comprobante::class);
    }

    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedor::class);
    }

    public function tienda(): BelongsTo
    {
        return $this->belongsTo(Tienda::class);
    }

    public function egreso(): BelongsTo
    {
        return $this->belongsTo(Egreso::class);
    }

    public function cuentasPorPagar(): HasMany // Cambiado a hasMany
    {
        return $this->hasMany(CuentasPorPagar::class, 'compra_id');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleCompra::class, 'compra_id');
    }
}