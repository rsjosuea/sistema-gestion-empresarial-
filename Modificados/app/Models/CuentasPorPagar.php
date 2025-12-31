<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Compra;

class CuentasPorPagar extends Model
{
    use HasFactory;

    protected $table = 'cuentas_por_pagar';

    protected $fillable = ['compra_id', 'proveedor_id', 'saldo_pendiente'];

    public function proveedor(): BelongsTo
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