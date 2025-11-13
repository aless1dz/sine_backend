<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasCampus;

class ConceptoBeca extends Model
{
    use HasCampus;
    protected $table = 'conceptos_beca';
    protected $fillable = [
        'nombre',
        'activa',
        'campus_id',
    ];

    public function becas()
    {
        return $this->hasMany(Beca::class, 'concepto_becas_id');
    }
    public function campus()
    {
        return $this->belongsTo(Campus::class, 'campus_id');
    }
}
