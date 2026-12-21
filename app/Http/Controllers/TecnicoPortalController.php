<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\ProyectoTecnicaItem;
use Illuminate\Http\Request;

class TecnicoPortalController extends Controller
{
    public function show(string $token)
    {
        $proyecto = Proyecto::with([
            'tecnicaItems',
            'obras' => fn ($q) => $q->where('activa', true)->orderBy('orden')->orderBy('id'),
        ])
            ->where('tech_token', $token)
            ->firstOrFail();

        $items = $proyecto->tecnicaItems;
        $resumen = $this->buildResumen($items);

        // Solo títulos y modalidad del repertorio (para saber qué temas son cantados/instrumentales — SIN audios, SIN Full Score, SIN costos)
        $programa = $proyecto->obras->map(fn ($o) => [
            'orden' => $o->orden,
            'titulo' => $o->titulo,
            'tipo' => $o->tipo,
            'tipo_label' => $o->tipo_label,
            'tonalidad' => $o->tonalidad,
        ]);

        return view('tecnico.portal', compact('proyecto', 'items', 'resumen', 'programa', 'token'));
    }

    public function actualizarItem(Request $request, string $token, ProyectoTecnicaItem $item)
    {
        $proyecto = Proyecto::where('tech_token', $token)->firstOrFail();
        abort_if($item->proyecto_id !== $proyecto->id, 404);

        $validated = $request->validate([
            'estado' => 'required|in:si,no,pendiente',
            'tipo_microfono' => 'nullable|string|max:140',
            'tecnico_nota' => 'nullable|string|max:255',
        ]);

        $valor = match ($validated['estado']) {
            'si' => true,
            'no' => false,
            default => null,
        };

        $updateData = [
            'tecnico_tiene_microfono' => $valor,
            'tecnico_actualizado_at' => now(),
        ];

        if ($request->has('tipo_microfono')) {
            $updateData['tipo_microfono'] = $validated['tipo_microfono'] !== '' ? $validated['tipo_microfono'] : null;
        }

        if ($request->has('tecnico_nota')) {
            $updateData['tecnico_nota'] = $validated['tecnico_nota'] !== '' ? $validated['tecnico_nota'] : null;
        }

        $item->update($updateData);

        if ($request->expectsJson()) {
            $items = $proyecto->tecnicaItems()->get();
            return response()->json([
                'ok' => true,
                'item_id' => $item->id,
                'estado' => $validated['estado'],
                'tipo_microfono' => $item->tipo_microfono,
                'tecnico_nota' => $item->tecnico_nota,
                'resumen' => $this->buildResumen($items),
            ]);
        }

        return back()->with('success', 'Estado actualizado.');
    }

    private function buildResumen($items): array
    {
        return [
            'total_canales' => $items->count(),
            'total_instrumentos' => (int) $items->sum('cantidad'),
            'total_microfonos' => (int) $items->where('requiere_microfono', true)->sum('cantidad'),
            'total_di' => (int) $items->where('requiere_di', true)->sum('cantidad'),
            'total_retornos' => (int) $items->where('requiere_retorno', true)->sum('cantidad'),
            'total_atriles' => (int) $items->where('requiere_atril', true)->sum('cantidad'),
            'total_sillas' => (int) $items->where('requiere_silla', true)->sum('cantidad'),
            'confirmados_si' => $items->where('tecnico_tiene_microfono', true)->count(),
            'confirmados_no' => $items->where('tecnico_tiene_microfono', false)->count(),
            'pendientes' => $items->whereNull('tecnico_tiene_microfono')->count(),
        ];
    }
}
