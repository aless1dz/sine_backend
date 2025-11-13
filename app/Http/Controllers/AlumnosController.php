<?php

namespace App\Http\Controllers;


use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
class AlumnosController extends Controller
{
    public function index() {
       $alumnos = DB::table('users as u')
            ->select([
                'u.id as alumno_id',
                DB::raw('CONCAT(u.name, " ", u.lastname) as nombre_completo'),
                'u.matricula',
                'car.nombre as carrera',
                'cam.nombre as campus'
            ])
            ->leftJoin('carreras as car', 'car.id', '=', 'u.carrera_id')
            ->leftJoin('campus as cam', 'cam.id', '=', 'u.campus_id')
            ->where('u.rols_id', 3)
            ->get();

        return response()->json($alumnos);
    }
}
