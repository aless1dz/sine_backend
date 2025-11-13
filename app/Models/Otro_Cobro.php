<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasCampus;

class Otro_Cobro extends Model
{
    use HasCampus;
    protected $table = 'otros_cobros';
    protected $fillable = [
        'nombre',
        'cantidad',
        'aplicacion',
        'nivel_id',
        'grado_grupo',
        'alumno_id',
        'activo',
        'campus_id',
    ];

    public function nivel()
    {
        return $this->belongsTo(Nivel::class, 'nivel_id');
    }
    public function alumno()
    {
        return $this->belongsTo(User::class, 'alumno_id');
    }
    public function cobros()
    {
        return $this->hasMany(Cobro::class, 'otro_cobro_id');
    }
    public function campus()
    {
        return $this->belongsTo(Campus::class, 'campus_id');
    }
}
