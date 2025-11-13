<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasStatus;

class Tarea extends Model
{
    use HasFactory, HasStatus;

    protected $fillable = [
        'curso_id', 'creador_id', 'titulo', 'instrucciones', 'fecha_entrega', 'puntaje_maximo', 'status',
    ];

    protected $casts = [
        'fecha_entrega' => 'datetime',
    ];

    public function curso()
    {
        return $this->belongsTo(Curso::class);
    }

    public function creador()
    {
        return $this->belongsTo(User::class, 'creador_id');
    }

    public function entregas()
    {
        return $this->hasMany(Entrega::class);
    }
}


