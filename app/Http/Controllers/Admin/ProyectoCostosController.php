<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proyecto;
use App\Models\ProyectoCosto;
use Illuminate\Http\Request;

class ProyectoCostosController extends Controller
{
    public function store(Request $request, Proyecto $proyecto)
    {
        abort_unless($request->user()->isAdmin(), 403, 'El módulo de costos es exclusivo del Administrador.');

        $validated = $request->validate([
            'categoria' => 'required|in:' . implode(',', array_keys(ProyectoCosto::CATEGORIAS)),
            'concepto' => 'required|string|max:180',
            'proveedor' => 'nullable|string|max:140',
            'contacto_proveedor' => 'nullable|string|max:80',
            'monto_gs' => 'required|integer|min:0',
            'estado' => 'required|in:presupuestado,cubierto,pendiente,pagado',
            'notas' => 'nullable|string|max:1000',
        ]);

        $proyecto->costos()->create($validated);

        return redirect()
            ->route('admin.proyectos.show', ['proyecto' => $proyecto, 'tab' => 'costos'])
            ->with('success', "Costo '{$validated['concepto']}' registrado.");
    }

    public function update(Request $request, Proyecto $proyecto, ProyectoCosto $costo)
    {
        abort_unless($request->user()->isAdmin(), 403, 'El módulo de costos es exclusivo del Administrador.');
        abort_if($costo->proyecto_id !== $proyecto->id, 404);

        $validated = $request->validate([
            'categoria' => 'required|in:' . implode(',', array_keys(ProyectoCosto::CATEGORIAS)),
            'concepto' => 'required|string|max:180',
            'proveedor' => 'nullable|string|max:140',
            'contacto_proveedor' => 'nullable|string|max:80',
            'monto_gs' => 'required|integer|min:0',
            'estado' => 'required|in:presupuestado,cubierto,pendiente,pagado',
            'notas' => 'nullable|string|max:1000',
        ]);

        $costo->update($validated);

        return redirect()
            ->route('admin.proyectos.show', ['proyecto' => $proyecto, 'tab' => 'costos'])
            ->with('success', "Costo '{$costo->concepto}' actualizado.");
    }

    public function destroy(Request $request, Proyecto $proyecto, ProyectoCosto $costo)
    {
        abort_unless($request->user()->isAdmin(), 403, 'El módulo de costos es exclusivo del Administrador.');
        abort_if($costo->proyecto_id !== $proyecto->id, 404);

        $concepto = $costo->concepto;
        $costo->delete();

        return redirect()
            ->route('admin.proyectos.show', ['proyecto' => $proyecto, 'tab' => 'costos'])
            ->with('success', "Costo '{$concepto}' eliminado.");
    }
}
