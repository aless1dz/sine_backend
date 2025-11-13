<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasCampus;

class Registration extends Model
{
    use HasCampus;
    protected $table = 'registrations';

    protected $fillable = [
        'nombre',
        'nivel_id',
        'ciclo_id',
        'cantidad',
        'limite_pago',
        'ultimo_cargo',
        'alumnos_sin_cargo',
        'alumnos_con_cargo',
        'activo'
    ];

    protected $casts = [
        'limite_pago' => 'date',
        'ultimo_cargo' => 'date',
        'ultimo_pago',
        'activo',
        'campus_id',
    ];

    public function nivel()
    {
        return $this->belongsTo(Nivel::class, 'nivel_id');
    }

    public function cicloEscolar()
    {
        return $this->belongsTo(CicloEscolar::class, 'ciclo_id');
    }

    public function cobros()
    {
        return $this->hasMany(Cobro::class, 'registration_id');
    }

    public function cargos()
    {
        return $this->hasMany(CargoInscripcion::class);
    }
    public function campus()
    {
        return $this->belongsTo(Campus::class, 'campus_id');
    }
}
