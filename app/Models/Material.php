<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasStatus;
use App\Models\Traits\HasCampus;

class Material extends Model
{
    use HasFactory, HasStatus, HasCampus;

    protected $table = 'materiales';

    protected $fillable = [
        'curso_id', 'autor_id', 'titulo', 'descripcion', 'archivo_path', 'url', 'status', 'campus_id'
    ];

    public function curso()
    {
        return $this->belongsTo(Curso::class);
    }

    public function autor()
    {
        return $this->belongsTo(User::class, 'autor_id');
    }
    public function campus() {
        return $this->belongsTo(Campus::class);
    }
}


