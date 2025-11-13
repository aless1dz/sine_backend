<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasCampus;

class Nivel extends Model
{
    use HasCampus;
    protected $table = 'niveles';
    protected $fillable = [
        'nombre',
        'activo',
        'campus_id',
    ];

    public function alumnos() {
        return $this->hasMany(AlumnoDato::class);
    }
    public function cursos() {
        return $this->hasMany(Curso::class);
    }

    public function ciclosEscolares() {
        return $this->hasMany(CicloEscolar::class);
    }
    public function descuentos() {
        return $this->hasMany(Descuento::class);
    }
    public function otrosCobros(){
        return $this->hasMany(Otro_Cobro::class);
    }
    public function becas() {
        return $this->hasMany(Beca::class);
    }
    public function campus()
    {
        return $this->belongsTo(Campus::class, 'campus_id');
    }
    public function colegiaturas()
    {
        return $this->hasMany(Colegiatura::class, 'nivel_id');
    }
}
