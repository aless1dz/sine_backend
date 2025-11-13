<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogoCurso extends Model
{
    protected $table = 'catalogos_cursos';

    protected $fillable = [
        'titulo',
        'descripcion',
        'planeacion_id',
        'materia_id',
    ];

    public function planeacion()
    {
        return $this->belongsTo(Planeacion::class, 'planeacion_id');
    }

    public function materia()
    {
        return $this->belongsTo(Materia::class, 'materia_id');
    }
    public function cursos()
    {
        return $this->hasMany(Curso::class, 'catalogos_curso_id');
    }
}
