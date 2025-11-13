<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasCampus;

class MotivoDescuento extends Model
{
    use HasCampus;
    protected $table = 'motivos_descuento';
    protected $fillable = [
        'nombre',
        'campus_id',
    ];


    public function descuentos()
    {
        return $this->hasMany(Descuento::class, 'motivo_descuento_id');
    }
    public function campus()
    {
        return $this->belongsTo(Campus::class, 'campus_id');
    }
}
