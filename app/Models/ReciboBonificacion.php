<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReciboBonificacion extends Model
{
    protected $table = 'recibos_bonificaciones';
    
    protected $fillable = [
        'recibo_id',
        'bonificacion_id', // referencia a la beca/descuento aplicado
        'tipo', // porcentaje, cantidad
        'cantidad',
    ];

    protected $casts = [
        'cantidad' => 'decimal:2',
    ];

    public function recibo()
    {
        return $this->belongsTo(Recibo::class);
    }

    public function bonificacion()
    {
        return $this->belongsTo(Beca::class, 'bonificacion_id');
    }
}

