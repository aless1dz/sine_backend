<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasStatus;

class Curso extends Model
{
    use HasFactory, HasStatus;

    protected $fillable = [
        'titulo', 'descripcion', 'codigo', 'seccion', 'propietario_id', 'archivado', 'status', 'ciclo_escolar_id',  'catalogo_curso_id', 'profesor_id'
    ];

    public function propietario()
    {
        return $this->belongsTo(User::class, 'propietario_id');
    }

    public function inscripciones()
    {
        return $this->hasMany(Inscripcion::class);
    }

    public function anuncios()
    {
        return $this->hasMany(Anuncio::class);
    }

    public function tareas()
    {
        return $this->hasMany(Tarea::class);
    }

    public function materiales()
    {
        return $this->hasMany(Material::class);
    }
    public function planeacion()
    {
        return $this->belongsTo(Planeacion::class);
    }
    public function ciclo_escolar()
    {
        return $this->belongsTo(CicloEscolar::class, 'ciclo_escolar_id');
    }
    
    public function calificaicones()
    {
        return $this->hasMany(Calificacion::class, 'curso_id');
    }
    public function cobros() {
        return $this->hasMany(Cobro::class, 'curso_id');
    }
    public function campus() {
        return $this->belongsTo(Campus::class);
    }
    public function catalogosCurso()
    {
        return $this->belongsTo(CatalogoCurso::class, 'catalogos_curso_id');
    }
    public function profesor()
    {
        return $this->belongsTo(User::class, 'profesor_id');
    }

}


