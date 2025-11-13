<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasCampus;

class carreras extends Model
{
    use HasCampus;
    protected $table = 'carreras';

    protected $fillable = [
        'nombre',
        'descripcion',
        'campus_id',
        'activo',
    ];


    public function users()
    {
        return $this->hasMany(User::class, 'carrera_id');
    }
    public function campus()
    {
        return $this->belongsTo(Campus::class, 'campus_id');
    }
}
