<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comentario extends Model
{
    use HasFactory;

    protected $fillable = [
        'tarea_id', 'autor_id', 'contenido', 'status',
    ];

    public function tarea()
    {
        return $this->belongsTo(Tarea::class);
    }

    public function autor()
    {
        return $this->belongsTo(User::class, 'autor_id');
    }
}


