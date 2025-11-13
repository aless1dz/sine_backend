<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Traits\HasStatus;
use App\Models\Traits\HasCampus;

class Reportes extends Model
{
    use HasFactory, HasStatus, HasCampus;

    protected $table = 'reportes';

    protected $fillable = [
        'alumno_id',
        'titulo',
        'tipo',
        'descripcion',
        'fecha',
        'creado_por_id',
        'estado',
        'status',
        'campus_id',
    ];

    protected $casts = [
        'fecha' => 'datetime',
        'status' => 'boolean',
    ];

    public function alumno()
    {
        return $this->belongsTo(User::class, 'alumno_id');
    }

    public function creador()
    {
        return $this->belongsTo(User::class, 'creado_por_id');
    }
    public function campus() {
        return $this->belongsTo(Campus::class);
    }
}
