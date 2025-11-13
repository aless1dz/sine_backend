<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasStatus;

class Inscripcion extends Model
{
    use HasFactory, HasStatus;

    protected $table = 'inscripciones';

    protected $fillable = [
        'curso_id', 'user_id', 'rol', 'status',
    ];

    public function curso()
    {
        return $this->belongsTo(Curso::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}


