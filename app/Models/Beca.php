<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasCampus;

class Beca extends Model
{
    use HasFactory, HasCampus;

    protected $fillable = [
        'alumno_id',
        'concepto_becas_id',
        'ciclo_escolar_id',
        'nivel_id',
        'porcentaje',
        'comentario',
        'activa',
        'campus_id',
    ];

    public function alumno()
    {
        return $this->belongsTo(User::class, 'alumno_id');
    }

   public function conceptoBeca()
{
    return $this->belongsTo(ConceptoBeca::class, 'concepto_becas_id');
}

    public function concepto()
    {
        return $this->belongsTo(ConceptoBeca::class, 'concepto_becas_id');
    }

public function cicloEscolar()
{
    return $this->belongsTo(CicloEscolar::class, 'ciclo_escolar_id');
}


    public function nivel()
    {
        return $this->belongsTo(Nivel::class, 'nivel_id');
    }
    public function campus()
    {
        return $this->belongsTo(Campus::class);
    }

    public function cobros()
    {
        return $this->hasMany(Cobro::class);
    }
}
