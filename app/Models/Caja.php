<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasCampus;

class Caja extends Model
{
    use HasCampus;
    protected $fillable = ['nombre', 'responsable_id', 'descripcion', 'activa', 'campus_id'];

    public function responsable() {
        return $this->belongsTo(User::class, 'responsable_id');
    }

    public function cobros() {
        return $this->hasMany(Cobro::class, 'caja_id');
    }

    public function pagos() {
        return $this->hasMany(Pago::class, 'caja_id');
    }
    public function campus()
    {
        return $this->belongsTo(Campus::class);
    }
}

