<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nomina extends Model
{
    use HasFactory;

    protected $fillable = [
        'empleado_id',
        'fecha',
        'monto',
    ];

    public function empleado()
    {
        return $this->belongsTo(Empleado::class);
    }
}