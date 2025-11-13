<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasCampus;

class AlumnoDato extends Model
{
    use HasCampus;
    protected $table = 'alumno_datos';
    protected $fillable = [
        'user_id',
        'nivel_id',
        'ciclo_escolar_id',
        'curso_id',
        'grado',
        'grupo',
        'grado_grupo',
        'becado',
        'campus_id',
    ];

    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function nivel() {
        return $this->belongsTo(Nivel::class);
    }
    public function curso() {
        return $this->belongsTo(Curso::class);
    }

    public function cicloEscolar() {
        return $this->belongsTo(CicloEscolar::class, 'ciclo_escolar_id');
    }

    public function campus() {
        return $this->belongsTo(Campus::class);
    }


}
