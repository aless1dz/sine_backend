<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasCampus;

class Recibo extends Model
{
    use HasCampus;
    
    protected $fillable = [
        'numero_recibo',
        'alumno_id',
        'caja_id',
        'corte_caja_id',
        'user_id', // usuario que creó el recibo
        'monto_total',
        'fecha_emision',
        'fecha_pago',
        'tipo_pago_id',
        'facturado',
        'estado', // activo, cancelado, en espera de facturación
        'folio_cajas',
        'comentario',
        'folio_respaldo',
        'fecha_folio_respaldo',
        'banco_id',
        'campus_id',
        'especial', // si es un cobro especial
    ];

    protected $casts = [
        'fecha_emision' => 'date',
        'fecha_pago' => 'date',
        'fecha_folio_respaldo' => 'date',
        'monto_total' => 'decimal:2',
        'facturado' => 'boolean',
        'especial' => 'boolean',
    ];

    public function alumno()
    {
        return $this->belongsTo(User::class, 'alumno_id');
    }

    public function caja()
    {
        return $this->belongsTo(Caja::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tipoPago()
    {
        return $this->belongsTo(TipoPago::class, 'tipo_pago_id');
    }

    public function banco()
    {
        return $this->belongsTo(Banco::class, 'banco_id');
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class);
    }

    public function recibosColegiaturas()
    {
        return $this->hasMany(ReciboColegiatura::class);
    }

    public function recibosOtrosCobros()
    {
        return $this->hasMany(ReciboOtroCobro::class);
    }

    public function recibosInscripciones()
    {
        return $this->hasMany(ReciboInscripcion::class);
    }

    public function recibosBonificaciones()
    {
        return $this->hasMany(ReciboBonificacion::class);
    }

    public function corteCaja()
    {
        return $this->belongsTo(CorteCaja::class);
    }

    public function campus()
    {
        return $this->belongsTo(Campus::class);
    }
}

