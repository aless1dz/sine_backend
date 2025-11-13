<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materia extends Model
{
    protected $table = 'materias';

    protected $fillable = [
        'nombre',
        'descripcion',
        'codigo',
        'activo',
    ];

    public function catalogosCursos()
    {
        return $this->hasMany(CatalogoCurso::class, 'materia_id');
    }
}
