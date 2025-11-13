<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasStatus;
use Illuminate\Support\Facades\Storage;

class Entrega extends Model
{
    use HasFactory, HasStatus;

    protected $fillable = [
        'tarea_id', 'alumno_id', 'descripcion', 'archivo_path', 'enlace', 'entregado_en', 'calificacion', 'retroalimentacion', 'calificado_por_id', 'status',
    ];

    protected $casts = [
        'entregado_en' => 'datetime',
    ];

    protected $appends = ['archivo_url'];

    public function tarea()
    {
        return $this->belongsTo(Tarea::class);
    }

    public function alumno()
    {
        return $this->belongsTo(User::class, 'alumno_id');
    }

    public function calificadoPor()
    {
        return $this->belongsTo(User::class, 'calificado_por_id');
    }

    public function getArchivoUrlAttribute(): ?string
    {
        if (! $this->archivo_path) {
            return null;
        }
        return url(Storage::url($this->archivo_path));
    }
}


