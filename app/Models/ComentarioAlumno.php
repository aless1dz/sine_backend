<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasCampus;

class ComentarioAlumno extends Model
{
    use HasCampus;
    
    protected $table = 'comentarios_alumnos';
    
    protected $fillable = [
        'alumno_id',
        'user_id', // usuario que creó el comentario
        'comentario',
        'campus_id',
    ];

    public function alumno()
    {
        return $this->belongsTo(User::class, 'alumno_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function campus()
    {
        return $this->belongsTo(Campus::class);
    }
}

