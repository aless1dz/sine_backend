<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasCampus;

class Salida extends Model
{
    use HasCampus;
    
    protected $fillable = [
        'corte_caja_id',
        'entrega_id',
        'recibe_id',
        'nombre_recibe',
        'concepto',
        'cantidad',
        'tipo_pago_id',
        'observacion',
        'fecha',
        'hora',
        'campus_id',
    ];

    protected $casts = [
        'fecha' => 'date',
        'cantidad' => 'decimal:2',
    ];

    public function corteCaja()
    {
        return $this->belongsTo(CorteCaja::class);
    }

    public function tipoPago()
    {
        return $this->belongsTo(TipoPago::class, 'tipo_pago_id');
    }

    public function entrega()
    {
        return $this->belongsTo(User::class, 'entrega_id');
    }

    public function recibe()
    {
        return $this->belongsTo(User::class, 'recibe_id');
    }

    public function campus()
    {
        return $this->belongsTo(Campus::class);
    }
}

