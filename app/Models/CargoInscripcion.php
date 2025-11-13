<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CargoInscripcion extends Model
{
    protected $table = 'cargo_inscripcions';

    protected $fillable = [
        'registration_id',
        'alumno_id',
        'cantidad',
        'fecha_cargo',
        'pagado'
    ];

    public function registration()
    {
        return $this->belongsTo(Registration::class, 'registration_id');
    }

    public function alumno()
    {
        return $this->belongsTo(User::class, 'alumno_id');
    }
}
