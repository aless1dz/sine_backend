<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReciboColegiatura extends Model
{
    protected $table = 'recibos_colegiaturas';
    
    protected $fillable = [
        'recibo_id',
        'colegiatura_id', // referencia al cobro de colegiatura
        'fecha_limite_pago',
        'cantidad',
    ];

    protected $casts = [
        'fecha_limite_pago' => 'date',
        'cantidad' => 'decimal:2',
    ];

    public function recibo()
    {
        return $this->belongsTo(Recibo::class);
    }

    public function colegiatura()
    {
        return $this->belongsTo(Cobro::class, 'colegiatura_id');
    }
}

