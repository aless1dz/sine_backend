<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasStatus;

class Anuncio extends Model
{
    use HasFactory, HasStatus;

    protected $fillable = [
        'curso_id', 'autor_id', 'contenido', 'status',
    ];

    public function curso()
    {
        return $this->belongsTo(Curso::class);
    }

    public function autor()
    {
        return $this->belongsTo(User::class, 'autor_id');
    }
}


