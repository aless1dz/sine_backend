<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Traits\HasStatus;
use App\Models\Traits\HasCampus;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasStatus, HasCampus;
    protected $fillable = [
        'name',
        'lastname',
        'age',
        'gender',
        'email',
        'matricula',
        'curp',
        'campus_id',
        'password',
        'password_changed_at',
        'password_set_by_admin_id',
        'rols_id',
        'email_verified_at',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'password_changed_at' => 'datetime',
    ];

    /**
     * @throws \RuntimeException si no hay series disponibles (001..999)
     */
    public static function generarMatricula(int $campusId, string $programa = 'I', ?int $anio = null): string
    {
        $anio = $anio ?: now()->year;
        $programa = strtoupper($programa);

        $prefijo = $anio . '0' . (int) $campusId;
        $lockKey = "matricula:{$prefijo}:{$programa}";

        return DB::transaction(function () use ($prefijo, $programa, $lockKey) {
            $got = collect(DB::select('SELECT GET_LOCK(?, 10) AS got', [$lockKey]))->first()->got ?? 0;
            if ((int)$got !== 1) {
                throw new \RuntimeException('No se pudo obtener el bloqueo para generar la matrícula.');
            }

            try {
                $ultima = self::query()
                    ->where('matricula', 'like', $prefijo . '___' . $programa)
                    ->orderBy('matricula', 'desc')
                    ->value('matricula');

                $siguiente = 1;
                if ($ultima) {
                    $serieActual = (int) substr($ultima, strlen($prefijo), 3);
                    $siguiente = $serieActual + 1;
                }

                while ($siguiente <= 999) {
                    $serie = str_pad((string) $siguiente, 3, '0', STR_PAD_LEFT);
                    $propuesta = $prefijo . $serie . $programa;

                    $existe = self::query()
                        ->where('matricula', $propuesta)
                        ->exists();

                    if (! $existe) {
                        return $propuesta;
                    }
                    $siguiente++;
                }

                throw new \RuntimeException('No hay series disponibles (001–999) para este año/campus.');
            } finally {
                DB::select('SELECT RELEASE_LOCK(?)', [$lockKey]);
            }
        });
    }

    public function rol()
    {
        return $this->belongsTo(Rol::class, 'rols_id');
    }

    public function cursosPropios()
    {
        return $this->hasMany(Curso::class, 'propietario_id');
    }

    public function inscripciones()
    {
        return $this->hasMany(Inscripcion::class);
    }
    public function campus()
    {
        return $this->belongsTo(Campus::class);
    }
    public function calificaciones()
    {
        return $this->hasMany(Calificacion::class, 'alumno_id');
    }

    public function cargoInscripcion()
    {
        return $this->hasMany(CargoInscripcion::class, 'alumno_id');
    }


    public function descuentos()
    {
        return $this->hasMany(Descuento::class, 'alumno_id');
    }

    public function otrosCobros()
    {
        return $this->hasMany(Otro_Cobro::class, 'alumno_id');
    }

    public function alumnoDatos()
    {
        return $this->hasOne(AlumnoDato::class, 'user_id');
    }
    public function cobros() {
        return $this->hasMany(Cobro::class, 'alumno_id');
    }

    public function pagos() {
        return $this->hasMany(Pago::class);
    }

    public function becas() {
        return $this->hasMany(Beca::class, 'alumno_id');
    }

    public function carrera()
    {
        return $this->belongsTo(carreras::class);
    }
public static function countStudentsByNivelAndCiclo($nivelId, $cicloId)
{
    return self::whereHas('alumnoDatos', function($query) use ($nivelId, $cicloId) {
        $query->where('nivel_id', $nivelId)
              ->where('ciclo_escolar_id', $cicloId);
    })
    ->where('rols_id', 3)
    ->where('status', true)
    ->count();
}




}
