<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cargo extends Model
{
    protected $fillable = [
        'alumno_id',
        'tipo',
        'registration_id',
        'colegiatura_id',
        'otro_cobro_id',
        'cantidad',
        'fecha_cargo',
        'fecha_limite_pago',
        'pagado'
    ];

    protected $casts = [
        'fecha_cargo' => 'date',
        'fecha_limite_pago' => 'date',
        'pagado' => 'boolean',
    ];

    public function alumno()
    {
        return $this->belongsTo(User::class, 'alumno_id');
    }

    public function inscripcion()
    {
        return $this->belongsTo(Registration::class, 'registration_id');
    }

    public function colegiatura()
    {
        return $this->belongsTo(Colegiatura::class, 'colegiatura_id');
    }

    public function otroCobro()
    {
        return $this->belongsTo(Otro_Cobro::class, 'otro_cobro_id');
    }

    // Helper method to get charge description based on type
    public function getDescripcionAttribute()
    {
        switch ($this->tipo) {
            case 'inscripcion':
                return "Inscripción: " . ($this->inscripcion?->nombre ?? 'N/A');
            case 'colegiatura':
                return "Colegiatura: " . ($this->colegiatura?->nombre ?? 'N/A');
            case 'otro':
                return "Otro cobro: " . ($this->otroCobro?->nombre ?? 'N/A');
            default:
                return "Cargo desconocido";
        }
    }
}
