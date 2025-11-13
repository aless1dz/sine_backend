<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerfilCobro extends Model
{
    protected $table = 'perfiles_cobro';
    protected $fillable = [
        'nombre',
        'descripcion',
        'activo',
    ];

    public function alumnoDatos() {
        return $this->hasMany(AlumnoDato::class);
    }
    public function cobros() {
        return $this->hasMany(Cobro::class, 'perfil_cobro_id');
    }
}
