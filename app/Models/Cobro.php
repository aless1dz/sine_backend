<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasCampus;

class Cobro extends Model
{
    use HasCampus;
    protected $fillable = [
        'alumno_id',
        'registration_id',
        'colegiatura_id',
        'otro_cobro_id',
        'caja_id',
        'mes',
        'ciclo_escolar_id',
        'monto_original',
        'beca_aplicada',
        'descuento_aplicado',
        'total',
        'fecha_limite_pago',
        'pagado',
        'campus_id',
    ];
    protected $appends = ['tipo'];


    // app/Models/Cobro.php
    public function getTipoAttribute()
    {
        if ($this->colegiatura_id) return 'colegiatura';
        if ($this->registration_id) return 'inscripción';
        if ($this->otro_cobro_id) return 'otro_cobro';
        return 'otro';
    }


    public function alumno()
    {
        return $this->belongsTo(User::class, 'alumno_id');
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class);
    }

    public function perfil() {
        return $this->belongsTo(PerfilCobro::class);
    }

    public function curso() {
        return $this->belongsTo(Curso::class);
    }

    public function campus() {
        return $this->belongsTo(Campus::class);
    }
    public function colegiatura() {
        return $this->belongsTo(Colegiatura::class);
    }

    public function beca() {
        return $this->belongsTo(Beca::class);
    }
    public function descuento() {
        return $this->belongsTo(Descuento::class);
    }
    public function registration() {
        return $this->belongsTo(Registration::class);
    }
    public function otroCobro() {
        return $this->belongsTo(Otro_Cobro::class);
    }
}
