<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasCampus;

class Pago extends Model
{
    use HasCampus;
    protected $fillable = [
        'cobro_id',
        'user_id',
        'caja_id',
        'folio',
        'monto_pagado',
        'fecha_pago',
        'metodo_pago',
        'tipo',
        'facturado',
        'confirmado',
        'confirmado_por',
        'fecha_confirmacion',
        'campus_id',
    ];

    protected $casts = [
        'fecha_pago' => 'date',
        'fecha_confirmacion' => 'datetime',
        'facturado' => 'boolean',
        'confirmado' => 'boolean',
    ];

    public function cobro()
    {
        return $this->belongsTo(Cobro::class);
    }

    public function registradoPor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function confirmadoPor()
    {
        return $this->belongsTo(User::class, 'confirmado_por');
    }

    public function caja()
    {
        return $this->belongsTo(Caja::class);
    }
    public function campus() {
        return $this->belongsTo(Campus::class);
    }
}
