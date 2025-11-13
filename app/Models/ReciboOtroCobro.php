<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReciboOtroCobro extends Model
{
    protected $table = 'recibos_otros_cobros';
    
    protected $fillable = [
        'recibo_id',
        'otro_cobro_id',
        'pieza_concepto',
        'cantidad',
    ];

    protected $casts = [
        'cantidad' => 'decimal:2',
    ];

    public function recibo()
    {
        return $this->belongsTo(Recibo::class);
    }

    public function otroCobro()
    {
        return $this->belongsTo(Otro_Cobro::class, 'otro_cobro_id');
    }
}

