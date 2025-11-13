<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subtema extends Model
{
    protected $table = 'subtemas';

    protected $fillable = [
        'nombre',
        'descripcion',
        'unidad_id',
    ];

    public function unidad()
    {
        return $this->belongsTo(Unidad::class);
    }

    
}
