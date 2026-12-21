<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\ProyectoObra;
use Illuminate\Http\Request;

class PresentadoraPortalController extends Controller
{
    public function show(string $token)
    {
        $proyecto = Proyecto::with(['obras' => fn ($q) => $q->where('activa', true)->orderBy('orden')->orderBy('id')])
            ->where('presentadora_token', $token)
            ->firstOrFail();

        $obras = $proyecto->obras;
        $frecuencias = ProyectoObra::FRECUENCIAS_DISCURSO;

        return view('presentadora.portal', compact('proyecto', 'obras', 'frecuencias', 'token'));
    }

    public function actualizarDiscurso(Request $request, string $token, ProyectoObra $obra)
    {
        $proyecto = Proyecto::where('presentadora_token', $token)->firstOrFail();
        abort_if($obra->proyecto_id !== $proyecto->id, 404);

        $validated = $request->validate([
            'frecuencia_discurso' => 'required|in:' . implode(',', array_keys(ProyectoObra::FRECUENCIAS_DISCURSO)),
            'discurso_presentadora' => 'nullable|string|max:5000',
        ]);

        $obra->update([
            'frecuencia_discurso' => $validated['frecuencia_discurso'],
            'discurso_presentadora' => $validated['discurso_presentadora'] !== '' ? $validated['discurso_presentadora'] : null,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'id' => $obra->id,
                'frecuencia_discurso' => $obra->frecuencia_discurso,
                'frecuencia_label' => $obra->frecuencia_label,
                'discurso_presentadora' => $obra->discurso_presentadora,
            ]);
        }

        return back()->with('success', 'Discurso guardado.');
    }

    public function exportar(string $token)
    {
        $proyecto = Proyecto::with(['obras' => fn ($q) => $q->where('activa', true)->orderBy('orden')->orderBy('id')])
            ->where('presentadora_token', $token)
            ->firstOrFail();

        $obras = $proyecto->obras;

        return view('presentadora.exportar', compact('proyecto', 'obras'));
    }

    public function exportarAdmin(Proyecto $proyecto)
    {
        $proyecto->load(['obras' => fn ($q) => $q->where('activa', true)->orderBy('orden')->orderBy('id')]);
        $obras = $proyecto->obras;

        return view('presentadora.exportar', compact('proyecto', 'obras'));
    }
}
