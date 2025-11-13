<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasCampus;

class Descuento extends Model
{
    use HasCampus;
    protected $table = 'descuentos';
    protected $fillable = [
        'alumno_id',
        'nivel_id',
        'grado_grupo',
        'ciclo_escolar_id',
        'tipo',
        'valor',
        'motivo_descuento_id',
        'campus_id',
    ];
    public function alumno()
    {
        return $this->belongsTo(User::class, 'alumno_id');
    }
    public function nivel()
    {
        return $this->belongsTo(Nivel::class, 'nivel_id');
    }
    public function cicloEscolar()
    {
        return $this->belongsTo(CicloEscolar::class, 'ciclo_escolar_id');
    }
    public function motivo()
    {
        return $this->belongsTo(MotivoDescuento::class, 'motivo_descuento_id');
    }
    public function campus()
    {
        return $this->belongsTo(Campus::class, 'campus_id');
    }

    public function cobros()
    {
        return $this->hasMany(Cobro::class);
    }
}
