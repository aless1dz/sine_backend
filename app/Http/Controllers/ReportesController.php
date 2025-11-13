<?php

namespace App\Http\Controllers;

use App\Models\Reportes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportesController extends Controller
{
	public function index(Request $request)
	{
		$query = Reportes::query()->with(['alumno', 'creador'])->latest();
		if ($request->filled('alumno_id')) {
			$query->where('alumno_id', (int) $request->integer('alumno_id'));
		}
		if ($request->filled('estado')) {
			$query->where('estado', $request->string('estado'));
		}
		return response()->json($query->paginate(20));
	}

	public function store(Request $request)
	{
		$data = $request->validate([
			'alumno_id' => 'required|exists:users,id',
			'titulo' => 'required|string|max:255',
			'tipo' => 'required|string|max:50',
			'descripcion' => 'nullable|string',
			'fecha' => 'nullable|date',
			'estado' => 'nullable|string|in:abierto,en_proceso,cerrado',
		]);

		$reporte = Reportes::create($data + [
			'creado_por_id' => Auth::id(),
			'estado' => $data['estado'] ?? 'abierto',
		]);

		return response()->json($reporte->load(['alumno', 'creador']), 201);
	}

    public function show(Reportes $reporte)
    {
        // Incluir posibles cursos del alumno (inscripciones) para precargar en el form
        $reporte->load(['alumno', 'creador']);
        $inscripciones = \App\Models\Inscripcion::query()
            ->where('user_id', $reporte->alumno_id)
            ->where('status', 1)
            ->with(['curso:id,titulo'])
            ->get(['curso_id'])
            ->map(fn ($i) => ['id' => $i->curso_id, 'titulo' => $i->curso?->titulo])
            ->filter(fn ($c) => !empty($c['id']))
            ->values();

        return response()->json([
            'reporte' => $reporte,
            'cursos_del_alumno' => $inscripciones,
        ]);
    }

	public function update(Request $request, Reportes $reporte)
	{
		$data = $request->validate([
			'alumno_id' => 'sometimes|exists:users,id',
			'titulo' => 'sometimes|string|max:255',
			'tipo' => 'sometimes|string|max:50',
			'descripcion' => 'nullable|string',
			'fecha' => 'nullable|date',
			'estado' => 'nullable|string|in:abierto,en_proceso,cerrado',
			'status' => 'sometimes|boolean',
		]);

		$reporte->update($data);
		return response()->json($reporte->load(['alumno', 'creador']));
	}

	public function destroy(Reportes $reporte)
	{
		$reporte->delete();
		return response()->json(['message' => 'Reporte eliminado']);
	}
}


