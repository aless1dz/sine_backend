<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class ProfesorController extends Controller
{
    public function index()
    {

        $profesores = User::query()
    ->where('rols_id', '2')
    ->get();

return response()->json($profesores);

    }
}
