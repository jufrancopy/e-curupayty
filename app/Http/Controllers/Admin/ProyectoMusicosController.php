<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proyecto;
use App\Models\ProyectoMusico;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProyectoMusicosController extends Controller
{
    public function store(Request $request, Proyecto $proyecto)
    {
        $isAdmin = $request->user()->isAdmin();

        if ($isAdmin && $request->has('honorario_gs')) {
            $cleanHonorario = preg_replace('/\D+/', '', (string) $request->input('honorario_gs'));
            $request->merge(['honorario_gs' => $cleanHonorario === '' ? 0 : (int) $cleanHonorario]);
        }

        $rules = [
            'nombre' => 'required|string|max:140',
            'instrumento' => 'required|string|max:80',
            'parte_asignada' => 'nullable|string|max:80',
            'telefono' => 'nullable|string|max:40',
            'email' => 'nullable|email|max:120',
            'estado_confirmacion' => 'nullable|in:confirmado,pendiente,cancelado',
            'partes_ids' => 'nullable|array',
            'partes_ids.*' => 'integer|exists:proyecto_obra_partes,id',
        ];

        if ($isAdmin) {
            $rules['honorario_gs'] = 'nullable|integer|min:0';
            $rules['estado_pago'] = 'nullable|in:pendiente,parcial,pagado';
            $rules['notas_pago'] = 'nullable|string|max:500';
        }

        $validated = $request->validate($rules);

        $data = [
            'nombre' => $validated['nombre'],
            'instrumento' => $validated['instrumento'],
            'parte_asignada' => $validated['parte_asignada'] ?: $validated['instrumento'],
            'telefono' => $validated['telefono'] ?? null,
            'email' => $validated['email'] ?? null,
            'estado_confirmacion' => $validated['estado_confirmacion'] ?? 'confirmado',
            'magic_link_activo' => true,
        ];

        if ($isAdmin) {
            $data['honorario_gs'] = (int) ($validated['honorario_gs'] ?? 0);
            $data['estado_pago'] = $validated['estado_pago'] ?? 'pendiente';
            $data['notas_pago'] = $validated['notas_pago'] ?? null;
        }

        $musico = $proyecto->musicos()->create($data);

        if (!empty($validated['partes_ids'])) {
            $validIds = $this->filterPartesOfProject($proyecto, $validated['partes_ids']);
            $musico->partesAsignadas()->sync($validIds);
        }

        return redirect()
            ->route('admin.proyectos.show', ['proyecto' => $proyecto, 'tab' => 'musicos'])
            ->with('success', "Músico '{$musico->nombre}' agregado con enlace mágico listo.");
    }

    public function update(Request $request, Proyecto $proyecto, ProyectoMusico $musico)
    {
        abort_if($musico->proyecto_id !== $proyecto->id, 404);

        $isAdmin = $request->user()->isAdmin();

        if ($isAdmin && $request->has('honorario_gs')) {
            $cleanHonorario = preg_replace('/\D+/', '', (string) $request->input('honorario_gs'));
            $request->merge(['honorario_gs' => $cleanHonorario === '' ? 0 : (int) $cleanHonorario]);
        }

        $rules = [
            'nombre' => 'required|string|max:140',
            'instrumento' => 'required|string|max:80',
            'parte_asignada' => 'nullable|string|max:80',
            'telefono' => 'nullable|string|max:40',
            'email' => 'nullable|email|max:120',
            'estado_confirmacion' => 'required|in:confirmado,pendiente,cancelado',
            'magic_link_activo' => 'nullable|boolean',
            'partes_ids' => 'nullable|array',
            'partes_ids.*' => 'integer|exists:proyecto_obra_partes,id',
        ];

        if ($isAdmin) {
            $rules['honorario_gs'] = 'nullable|integer|min:0';
            $rules['estado_pago'] = 'nullable|in:pendiente,parcial,pagado';
            $rules['notas_pago'] = 'nullable|string|max:500';
        }

        $validated = $request->validate($rules);

        $data = [
            'nombre' => $validated['nombre'],
            'instrumento' => $validated['instrumento'],
            'parte_asignada' => $validated['parte_asignada'] ?: $validated['instrumento'],
            'telefono' => $validated['telefono'] ?? null,
            'email' => $validated['email'] ?? null,
            'estado_confirmacion' => $validated['estado_confirmacion'],
            'magic_link_activo' => $request->has('magic_link_activo') ? (bool) $request->boolean('magic_link_activo') : $musico->magic_link_activo,
        ];

        if ($isAdmin) {
            $data['honorario_gs'] = (int) ($validated['honorario_gs'] ?? $musico->honorario_gs);
            $data['estado_pago'] = $validated['estado_pago'] ?? $musico->estado_pago;
            $data['notas_pago'] = $validated['notas_pago'] ?? null;
        }

        $musico->update($data);

        if ($request->has('sync_partes')) {
            $validIds = $this->filterPartesOfProject($proyecto, $validated['partes_ids'] ?? []);
            $musico->partesAsignadas()->sync($validIds);
        }

        return redirect()
            ->route('admin.proyectos.show', ['proyecto' => $proyecto, 'tab' => 'musicos'])
            ->with('success', "Datos de '{$musico->nombre}' actualizados.");
    }

    public function regenerarToken(Proyecto $proyecto, ProyectoMusico $musico)
    {
        abort_if($musico->proyecto_id !== $proyecto->id, 404);

        $musico->update([
            'magic_token' => Str::random(40),
            'magic_link_activo' => true,
        ]);

        return redirect()
            ->route('admin.proyectos.show', ['proyecto' => $proyecto, 'tab' => 'musicos'])
            ->with('success', "Nuevo enlace mágico generado para '{$musico->nombre}'.");
    }

    public function togglePago(Request $request, Proyecto $proyecto, ProyectoMusico $musico)
    {
        abort_unless($request->user()->isAdmin(), 403, 'Solo el administrador puede gestionar pagos.');
        abort_if($musico->proyecto_id !== $proyecto->id, 404);

        $nuevoEstado = $musico->estado_pago === 'pagado' ? 'pendiente' : 'pagado';
        $musico->update(['estado_pago' => $nuevoEstado]);

        return redirect()
            ->route('admin.proyectos.show', ['proyecto' => $proyecto, 'tab' => 'musicos'])
            ->with('success', "Estado de pago de '{$musico->nombre}' actualizado a: {$nuevoEstado}.");
    }

    public function destroy(Proyecto $proyecto, ProyectoMusico $musico)
    {
        abort_if($musico->proyecto_id !== $proyecto->id, 404);

        $nombre = $musico->nombre;
        $musico->delete();

        return redirect()
            ->route('admin.proyectos.show', ['proyecto' => $proyecto, 'tab' => 'musicos'])
            ->with('success', "Músico '{$nombre}' removido del proyecto.");
    }

    private function filterPartesOfProject(Proyecto $proyecto, array $ids): array
    {
        if (empty($ids)) {
            return [];
        }

        return $proyecto->obras()
            ->with('partes')
            ->get()
            ->flatMap(fn ($o) => $o->partes->pluck('id'))
            ->intersect($ids)
            ->values()
            ->all();
    }
}
