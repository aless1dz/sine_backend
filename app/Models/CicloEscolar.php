<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CicloEscolar extends Model
{
    protected $table = 'ciclos_escolares';

    protected $fillable = [
        'nombre',
        'fecha_inicio',
        'fecha_fin',
    ];

    public function cursos()
    {
        return $this->hasMany(Curso::class, 'ciclo_escolar_id');
    }
    public function registrations()
    {
        return $this->hasMany(Registration::class, 'ciclo_id');
    }
    public function descuentos()
    {
        return $this->hasMany(Descuento::class, 'ciclo_escolar_id');
    }
    public function cobros()
    {
        return $this->hasMany(Cobro::class, 'ciclo_escolar_id');
    }
    public function becas()
    {
        return $this->hasMany(Beca::class, 'ciclo_escolar_id');
    }
    public function colegiaturas()
    {
        return $this->hasMany(Colegiatura::class, 'ciclo_escolar_id');
    }
}
