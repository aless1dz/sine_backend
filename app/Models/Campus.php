<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campus extends Model
{
    protected $table = 'campus';

    protected $fillable = [
        'nombre',
    ];


    public function users()
    {
        return $this->hasMany(User::class, 'campus_id');
    }
    public function carreras()
    {
        return $this->hasMany(carreras::class, 'campus_id');
    }
    public function materias()
    {
        return $this->hasMany(Materia::class, 'campus_id');
    }
    public function materiales()
    {
        return $this->hasMany(Material::class, 'campus_id');
    }
    public function cursos()
    {
        return $this->hasMany(Curso::class, 'campus_id');
    }
    public function cajas()
    {
        return $this->hasMany(Caja::class, 'campus_id');
    }
    public function descuentos()
    {
        return $this->hasMany(Descuento::class, 'campus_id');
    }
    public function calificaciones()
    {
        return $this->hasMany(Calificacion::class, 'campus_id');
    }
    public function registros()
    {
        return $this->hasMany(Registration::class, 'campus_id');
    }
    public function niveles()
    {
        return $this->hasMany(Nivel::class, 'campus_id');
    }
    public function otros_cobros()
    {
        return $this->hasMany(Otro_Cobro::class, 'campus_id');
    }
    public function cobros()
    {
        return $this->hasMany(Cobro::class, 'campus_id');
    }
    public function pagos()
    {
        return $this->hasMany(Pago::class, 'campus_id');
    }
    public function conceptos_beca()
    {
        return $this->hasMany(ConceptoBeca::class, 'campus_id');
    }
    public function becas()
    {
        return $this->hasMany(Beca::class, 'campus_id');
    }
    public function motivos_descuento()
    {
        return $this->hasMany(MotivoDescuento::class, 'campus_id');
    }
    public function reportes()
    {
        return $this->hasMany(Reportes::class, 'campus_id');
    }
    public function asistencias()
    {
        return $this->hasMany(Asistencia::class, 'campus_id');
    }
    public function alumno_datos()
    {
        return $this->hasMany(AlumnoDato::class, 'campus_id');
    }




}
