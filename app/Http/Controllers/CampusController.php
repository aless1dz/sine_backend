<?php

namespace App\Http\Controllers;

use App\Models\Campus;
use Illuminate\Http\Request;

class CampusController extends Controller
{
    /**
     * Obtener todos los campus
     */
    public function index()
    {
        $campus = Campus::all();
        return response()->json($campus);
    }

    /**
     * Obtener un campus específico
     */
    public function show($id)
    {
        $campus = Campus::find($id);
        
        if (!$campus) {
            return response()->json(['message' => 'Campus no encontrado.'], 404);
        }
        
        return response()->json($campus);
    }
}

