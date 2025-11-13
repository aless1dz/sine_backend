<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Planeacion extends Model
{
    protected $table = 'planeaciones';

    protected $fillable = [
        'nombre',
        'descripcion',
        'activo',
    ];

    public function unidades()
    {
        return $this->hasMany(Unidad::class);
    }
    public function catalogosCursos()
    {
        return $this->hasMany(CatalogoCurso::class, 'planeacion_id');
    }
}
