<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasCampus;

class ComprobantePago extends Model
{
    use HasCampus;
    
    protected $table = 'comprobantes_pago';
    
    protected $fillable = [
        'alumno_id',
        'archivo_path',
        'fecha_subida',
        'estado', // pendiente, aprobado, rechazado
        'recibo_id', // si se creó un recibo a partir de este comprobante
        'observaciones',
        'campus_id',
    ];

    protected $casts = [
        'fecha_subida' => 'datetime',
    ];

    public function alumno()
    {
        return $this->belongsTo(User::class, 'alumno_id');
    }

    public function recibo()
    {
        return $this->belongsTo(Recibo::class);
    }

    public function campus()
    {
        return $this->belongsTo(Campus::class);
    }
}

