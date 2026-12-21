<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;

class TecnicoPortalController extends Controller
{
    public function show(string $token)
    {
        $proyecto = Proyecto::with(['tecnicaItems', 'obras'])
            ->where('tech_token', $token)
            ->firstOrFail();

        $items = $proyecto->tecnicaItems;

        $resumen = [
            'total_canales' => $items->count(),
            'total_instrumentos' => (int) $items->sum('cantidad'),
            'total_microfonos' => (int) $items->where('requiere_microfono', true)->sum('cantidad'),
            'total_di' => (int) $items->where('requiere_di', true)->sum('cantidad'),
            'total_retornos' => (int) $items->where('requiere_retorno', true)->sum('cantidad'),
            'total_atriles' => (int) $items->where('requiere_atril', true)->sum('cantidad'),
            'total_sillas' => (int) $items->where('requiere_silla', true)->sum('cantidad'),
        ];

        // Solo títulos y modalidad del repertorio (para saber qué temas son cantados/instrumentales — SIN audios, SIN Full Score, SIN costos)
        $programa = $proyecto->obras->map(fn ($o) => [
            'orden' => $o->orden,
            'titulo' => $o->titulo,
            'tipo' => $o->tipo,
            'tipo_label' => $o->tipo_label,
            'tonalidad' => $o->tonalidad,
        ]);

        return view('tecnico.portal', compact('proyecto', 'items', 'resumen', 'programa'));
    }
}
