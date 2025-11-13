<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unidad extends Model
{
    protected $table = 'unidades';

    protected $fillable = [
        'nombre',
        'descripcion',
        'numero_unidad',      
        'planeacion_id', 
    ];

    public function subtemas()
    {
        return $this->hasMany(Subtema::class);
    }

    public function planeacion()
    {
        return $this->belongsTo(Planeacion::class);
    }
    public function calificaciones()
    {
        return $this->hasMany(Calificacion::class, 'unidad_id');
    }
}
