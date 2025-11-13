<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Colegiatura extends Model
{
    protected $fillable = [
    'mes',
    'nivel_id',
    'ciclo_escolar_id',
    'cantidad',
    'activo',
    'campus_id',
    'alumnos_con_cargo',
    'alumnos_sin_cargo',
    'ultimo_cargo',
    'fecha_cargo',
    'limite_pago',
    'pagado',
];


    protected $casts = [
        'fecha_cargo' => 'date',
        'limite_pago' => 'date',
        'pagado' => 'boolean',
    ];

    public function cicloEscolar()
    {
        return $this->belongsTo(CicloEscolar::class, 'ciclo_escolar_id');
    }

    public function nivel()
    {
        return $this->belongsTo(Nivel::class, 'nivel_id');
    }

    public function cobro()
    {
        return $this->hasMany(Cobro::class, 'colegiatura_id');
    }
}
