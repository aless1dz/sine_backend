<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasCampus;

class Calificacion extends Model
{
    use HasCampus;
    protected $table = 'calificaciones';

    protected $fillable = [
        'alumno_id',
        'curso_id',
        'calificacion',
        'fecha',
        'unidad_id',
        'campus_id',
    ];

    public function alumno()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function curso()
    {
        return $this->belongsTo(Curso::class, 'curso_id');
    }
    public function unidad()
    {
        return $this->belongsTo(Unidad::class, 'unidad_id');
    }
    public function campus()
    {
        return $this->belongsTo(Campus::class);
    }
}
