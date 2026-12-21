<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proyecto;
use App\Models\ProyectoTecnicaItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProyectoTecnicaController extends Controller
{
    public function store(Request $request, Proyecto $proyecto)
    {
        $validated = $request->validate([
            'canal' => 'nullable|integer|min:1|max:999',
            'instrumento' => 'required|string|max:120',
            'musico_nombre' => 'nullable|string|max:140',
            'cantidad' => 'nullable|integer|min:1|max:50',
            'requiere_microfono' => 'nullable|boolean',
            'tipo_microfono' => 'nullable|string|max:140',
            'requiere_di' => 'nullable|boolean',
            'requiere_retorno' => 'nullable|boolean',
            'requiere_atril' => 'nullable|boolean',
            'requiere_silla' => 'nullable|boolean',
            'ubicacion_escenario' => 'nullable|string|max:120',
            'notas' => 'nullable|string|max:300',
        ]);

        $proyecto->tecnicaItems()->create([
            'canal' => $validated['canal'] ?? (($proyecto->tecnicaItems()->max('canal') ?? 0) + 1),
            'instrumento' => $validated['instrumento'],
            'musico_nombre' => $validated['musico_nombre'] ?? null,
            'cantidad' => $validated['cantidad'] ?? 1,
            'requiere_microfono' => $request->boolean('requiere_microfono'),
            'tipo_microfono' => $validated['tipo_microfono'] ?? null,
            'requiere_di' => $request->boolean('requiere_di'),
            'requiere_plug' => $request->boolean('requiere_plug'),
            'requiere_retorno' => $request->boolean('requiere_retorno'),
            'requiere_atril' => $request->boolean('requiere_atril'),
            'lleva_atril_propio' => $request->boolean('lleva_atril_propio'),
            'requiere_silla' => $request->boolean('requiere_silla'),
            'ubicacion_escenario' => $validated['ubicacion_escenario'] ?? null,
            'notas' => $validated['notas'] ?? null,
        ]);

        return redirect()
            ->route('admin.proyectos.show', ['proyecto' => $proyecto, 'tab' => 'escenario'])
            ->with('success', "Canal '{$validated['instrumento']}' agregado a la planilla técnica.");
    }

    public function update(Request $request, Proyecto $proyecto, ProyectoTecnicaItem $item)
    {
        abort_if($item->proyecto_id !== $proyecto->id, 404);

        $validated = $request->validate([
            'canal' => 'nullable|integer|min:1|max:999',
            'instrumento' => 'required|string|max:120',
            'musico_nombre' => 'nullable|string|max:140',
            'cantidad' => 'nullable|integer|min:1|max:50',
            'tipo_microfono' => 'nullable|string|max:140',
            'ubicacion_escenario' => 'nullable|string|max:120',
            'notas' => 'nullable|string|max:300',
        ]);

        $updatePayload = [
            'canal' => $validated['canal'] ?? $item->canal,
            'instrumento' => $validated['instrumento'],
            'musico_nombre' => $validated['musico_nombre'] ?? null,
            'cantidad' => $validated['cantidad'] ?? 1,
            'requiere_microfono' => $request->boolean('requiere_microfono'),
            'tipo_microfono' => $validated['tipo_microfono'] ?? null,
            'requiere_di' => $request->boolean('requiere_di'),
            'requiere_plug' => $request->boolean('requiere_plug'),
            'requiere_retorno' => $request->boolean('requiere_retorno'),
            'requiere_atril' => $request->boolean('requiere_atril'),
            'requiere_silla' => $request->boolean('requiere_silla'),
            'ubicacion_escenario' => $validated['ubicacion_escenario'] ?? null,
            'notas' => $validated['notas'] ?? null,
        ];

        if ($request->has('has_atril_propio_field')) {
            $updatePayload['lleva_atril_propio'] = $request->boolean('lleva_atril_propio');
        }

        $item->update($updatePayload);

        return redirect()
            ->route('admin.proyectos.show', ['proyecto' => $proyecto, 'tab' => 'escenario'])
            ->with('success', "Canal '{$item->instrumento}' actualizado.");
    }

    public function toggleMicrofono(Proyecto $proyecto, ProyectoTecnicaItem $item)
    {
        abort_if($item->proyecto_id !== $proyecto->id, 404);

        $item->update(['requiere_microfono' => !$item->requiere_microfono]);

        return redirect()
            ->route('admin.proyectos.show', ['proyecto' => $proyecto, 'tab' => 'escenario'])
            ->with('success', $item->instrumento . ': ' . ($item->requiere_microfono ? 'Microfoneado (Sí)' : 'Sin micrófono (No)'));
    }

    public function toggleAtril(Request $request, Proyecto $proyecto, ProyectoTecnicaItem $item)
    {
        abort_if($item->proyecto_id !== $proyecto->id, 404);

        $nuevo = !$item->lleva_atril_propio;
        $item->update([
            'lleva_atril_propio' => $nuevo,
            'requiere_atril' => !$nuevo,
        ]);

        if ($request->expectsJson()) {
            $items = $proyecto->tecnicaItems()->get();
            return response()->json([
                'ok' => true,
                'id' => $item->id,
                'lleva_atril_propio' => $nuevo,
                'propios' => (int) $items->where('lleva_atril_propio', true)->sum('cantidad'),
                'faltan' => (int) $items->where('lleva_atril_propio', false)->sum('cantidad'),
            ]);
        }

        return redirect()
            ->route('admin.proyectos.show', ['proyecto' => $proyecto, 'tab' => 'escenario'])
            ->with('success', ($item->musico_nombre ?: $item->instrumento) . ': ' . ($nuevo ? '☑ Lleva su propio atril' : '☐ Falta atril'));
    }

    public function importarDesdeMusicos(Proyecto $proyecto)
    {
        $existentes = $proyecto->tecnicaItems()->pluck('musico_nombre')->filter()->map(fn ($n) => mb_strtolower($n))->all();
        $nextCanal = ($proyecto->tecnicaItems()->max('canal') ?? 0) + 1;
        $agregados = 0;

        foreach ($proyecto->musicos as $musico) {
            if (in_array(mb_strtolower($musico->nombre), $existentes, true)) {
                continue;
            }
            $inst = $musico->parte_asignada ?: $musico->instrumento;
            $esPiano = str_contains(mb_strtolower($inst), 'piano');

            $proyecto->tecnicaItems()->create([
                'canal' => $nextCanal++,
                'instrumento' => $inst,
                'musico_nombre' => $musico->nombre,
                'cantidad' => 1,
                'requiere_microfono' => !$esPiano,
                'tipo_microfono' => $esPiano ? 'Línea por Caja Directa (DI)' : null,
                'requiere_di' => $esPiano,
                'requiere_retorno' => true,
                'requiere_atril' => true,
                'requiere_silla' => !str_contains(mb_strtolower($inst), 'voz'),
            ]);
            $agregados++;
        }

        return redirect()
            ->route('admin.proyectos.show', ['proyecto' => $proyecto, 'tab' => 'escenario'])
            ->with('success', $agregados > 0 ? "Se importaron {$agregados} músico(s) a la planilla técnica." : 'Todos los músicos ya están en la planilla técnica.');
    }

    public function regenerarToken(Proyecto $proyecto)
    {
        $proyecto->update(['tech_token' => Str::random(40)]);

        return redirect()
            ->route('admin.proyectos.show', ['proyecto' => $proyecto, 'tab' => 'escenario'])
            ->with('success', 'Nuevo enlace técnico generado.');
    }

    public function destroy(Proyecto $proyecto, ProyectoTecnicaItem $item)
    {
        abort_if($item->proyecto_id !== $proyecto->id, 404);

        $nombre = $item->instrumento;
        $item->delete();

        return redirect()
            ->route('admin.proyectos.show', ['proyecto' => $proyecto, 'tab' => 'escenario'])
            ->with('success', "Canal '{$nombre}' eliminado de la planilla técnica.");
    }
}
