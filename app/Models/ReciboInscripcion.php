<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReciboInscripcion extends Model
{
    protected $table = 'recibos_inscripciones';

    protected $fillable = [
        'recibo_id',
        'registration_id',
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

    public function inscripcion()
    {
        return $this->belongsTo(Cobro::class, 'registration_id');
    }
}

