<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasCampus;

class CorteCaja extends Model
{
    use HasCampus;
    
    protected $table = 'cortes_caja';
    
    protected $fillable = [
        'numero_corte',
        'caja_id',
        'user_id', // usuario que hizo el corte
        'fecha_corte',
        'fecha_inicio',
        'fecha_fin',
        'monto_inicial',
        'monto_final',
        'total_ingresos',
        'total_salidas',
        'estado', // abierto, cerrado
        'campus_id',
    ];

    protected $casts = [
        'fecha_corte' => 'date',
        'fecha_inicio' => 'datetime',
        'fecha_fin' => 'datetime',
        'monto_inicial' => 'decimal:2',
        'monto_final' => 'decimal:2',
        'total_ingresos' => 'decimal:2',
        'total_salidas' => 'decimal:2',
    ];

    public function caja()
    {
        return $this->belongsTo(Caja::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function recibos()
    {
        return $this->hasMany(Recibo::class, 'corte_caja_id');
    }

    public function salidas()
    {
        return $this->hasMany(Salida::class);
    }

    public function campus()
    {
        return $this->belongsTo(Campus::class);
    }
}

