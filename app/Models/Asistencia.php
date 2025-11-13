<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasStatus;
use App\Models\Traits\HasCampus;

class Asistencia extends Model
{
    use HasFactory, HasStatus, HasCampus;

    protected $fillable = [
        'curso_id', 'alumno_id', 'profesor_id', 'tipo', 'fecha', 'estado', 'observaciones', 'tomado_por_id', 'status', 'campus_id'
    ];

    protected $casts = [
        'fecha' => 'date',
        'status' => 'boolean',
    ];

    public function curso()
    {
        return $this->belongsTo(Curso::class);
    }

    public function alumno()
    {
        return $this->belongsTo(User::class, 'alumno_id');
    }

    public function profesor()
    {
        return $this->belongsTo(User::class, 'profesor_id');
    }

    public function tomadoPor()
    {
        return $this->belongsTo(User::class, 'tomado_por_id');
    }
    
    public function campus()
    {
        return $this->belongsTo(Campus::class);
    }
    
    public function usuario()
    {
        // Retorna el usuario (alumno o profesor) según el tipo
        return $this->tipo === 'profesor' ? $this->profesor() : $this->alumno();
    }
}


