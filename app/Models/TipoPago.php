<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoPago extends Model
{
    protected $table = 'tipos_pago';
    
    protected $fillable = [
        'codigo',
        'nombre',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public function recibos()
    {
        return $this->hasMany(Recibo::class);
    }

    public function salidas()
    {
        return $this->hasMany(Salida::class);
    }
}

