<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proyecto;
use App\Models\ProyectoObra;
use App\Models\ProyectoObraParte;
use App\Services\PartesPdfSplitterService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProyectoObrasController extends Controller
{
    public function store(Request $request, Proyecto $proyecto)
    {
        $validated = $request->validate([
            'orden' => 'nullable|integer|min:1|max:999',
            'titulo' => 'required|string|max:160',
            'tipo' => 'required|in:cantado,instrumental',
            'tonalidad' => 'nullable|string|max:40',
            'arreglista' => 'nullable|string|max:120',
            'notas' => 'nullable|string|max:1000',
            'frecuencia_discurso' => 'nullable|in:' . implode(',', array_keys(ProyectoObra::FRECUENCIAS_DISCURSO)),
            'discurso_presentadora' => 'nullable|string|max:5000',
            'audio_file' => 'nullable|file|mimes:mp3,wav,m4a,ogg|max:40960',
            'partes_general_file' => 'nullable|file|mimes:pdf|max:30720',
            'full_score_file' => 'nullable|file|mimes:pdf|max:30720',
        ]);

        $base = "proyectos/{$proyecto->slug}";
        $slug = Str::slug($validated['titulo']);

        $data = [
            'orden' => $validated['orden'] ?? (($proyecto->obras()->max('orden') ?? 0) + 1),
            'titulo' => $validated['titulo'],
            'tipo' => $validated['tipo'],
            'tonalidad' => $validated['tonalidad'] ?? null,
            'arreglista' => $validated['arreglista'] ?? null,
            'notas' => $validated['notas'] ?? null,
            'frecuencia_discurso' => $validated['frecuencia_discurso'] ?? 'sin_discurso',
            'discurso_presentadora' => $validated['discurso_presentadora'] ?? null,
        ];

        if ($request->hasFile('audio_file')) {
            $ext = $request->file('audio_file')->getClientOriginalExtension();
            $data['audio_path'] = $request->file('audio_file')->storeAs("{$base}/audio", "{$slug}-" . time() . ".{$ext}", 'local');
        }

        if ($request->hasFile('partes_general_file')) {
            $data['partes_general_path'] = $request->file('partes_general_file')->storeAs("{$base}/partes", "{$slug}-partes-" . time() . ".pdf", 'local');
        }

        if ($request->hasFile('full_score_file')) {
            abort_unless($request->user()->canAccessFullScore(), 403, 'Solo el Director o Administrador puede subir Full Scores.');
            $data['full_score_path'] = $request->file('full_score_file')->storeAs("{$base}/full-score", "{$slug}-full-score-" . time() . ".pdf", 'local');
        }

        $obra = $proyecto->obras()->create($data);

        $msg = "Obra '{$validated['titulo']}' agregada al repertorio.";
        if ($request->hasFile('partes_general_file')) {
            $split = app(PartesPdfSplitterService::class)->splitForObra($proyecto, $obra);
            if ($split['ok'] && $split['count'] > 0) {
                $msg .= " Se separaron automáticamente {$split['count']} partes por instrumento.";
            }
        }

        return redirect()
            ->route('admin.proyectos.show', ['proyecto' => $proyecto, 'tab' => 'repertorio'])
            ->with('success', $msg);
    }

    public function update(Request $request, Proyecto $proyecto, ProyectoObra $obra)
    {
        abort_if($obra->proyecto_id !== $proyecto->id, 404);

        $validated = $request->validate([
            'orden' => 'nullable|integer|min:1|max:999',
            'titulo' => 'required|string|max:160',
            'tipo' => 'required|in:cantado,instrumental',
            'tonalidad' => 'nullable|string|max:40',
            'arreglista' => 'nullable|string|max:120',
            'notas' => 'nullable|string|max:1000',
            'frecuencia_discurso' => 'nullable|in:' . implode(',', array_keys(ProyectoObra::FRECUENCIAS_DISCURSO)),
            'discurso_presentadora' => 'nullable|string|max:5000',
            'audio_file' => 'nullable|file|mimes:mp3,wav,m4a,ogg|max:40960',
            'partes_general_file' => 'nullable|file|mimes:pdf|max:30720',
            'full_score_file' => 'nullable|file|mimes:pdf|max:30720',
        ]);

        $base = "proyectos/{$proyecto->slug}";
        $slug = Str::slug($validated['titulo']);

        $data = [
            'orden' => $validated['orden'] ?? $obra->orden,
            'titulo' => $validated['titulo'],
            'tipo' => $validated['tipo'],
            'tonalidad' => $validated['tonalidad'] ?? null,
            'arreglista' => $validated['arreglista'] ?? null,
            'notas' => $validated['notas'] ?? null,
            'frecuencia_discurso' => $validated['frecuencia_discurso'] ?? 'sin_discurso',
            'discurso_presentadora' => $validated['discurso_presentadora'] ?? null,
        ];

        if ($request->hasFile('audio_file')) {
            $ext = $request->file('audio_file')->getClientOriginalExtension();
            $data['audio_path'] = $request->file('audio_file')->storeAs("{$base}/audio", "{$slug}-" . time() . ".{$ext}", 'local');
        }

        if ($request->hasFile('partes_general_file')) {
            $data['partes_general_path'] = $request->file('partes_general_file')->storeAs("{$base}/partes", "{$slug}-partes-" . time() . ".pdf", 'local');
        }

        if ($request->hasFile('full_score_file')) {
            abort_unless($request->user()->canAccessFullScore(), 403, 'Solo el Director o Administrador puede subir Full Scores.');
            $data['full_score_path'] = $request->file('full_score_file')->storeAs("{$base}/full-score", "{$slug}-full-score-" . time() . ".pdf", 'local');
        }

        $obra->update($data);

        $msg = "Obra '{$obra->titulo}' actualizada.";
        if ($request->hasFile('partes_general_file')) {
            $split = app(PartesPdfSplitterService::class)->splitForObra($proyecto, $obra);
            if ($split['ok'] && $split['count'] > 0) {
                $msg .= " Se separaron automáticamente {$split['count']} partes por instrumento.";
            }
        }

        return redirect()
            ->route('admin.proyectos.show', ['proyecto' => $proyecto, 'tab' => 'repertorio'])
            ->with('success', $msg);
    }

    public function toggleActiva(Request $request, Proyecto $proyecto, ProyectoObra $obra)
    {
        abort_if($obra->proyecto_id !== $proyecto->id, 404);

        $obra->update(['activa' => !$obra->activa]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'id' => $obra->id,
                'activa' => $obra->activa,
            ]);
        }

        return redirect()
            ->route('admin.proyectos.show', ['proyecto' => $proyecto, 'tab' => 'repertorio'])
            ->with('success', "Obra '{$obra->titulo}' " . ($obra->activa ? 'activada' : 'inactivada') . '.');
    }

    public function reordenar(Request $request, Proyecto $proyecto)
    {
        $validated = $request->validate([
            'ordered_ids' => 'required|array|min:1',
            'ordered_ids.*' => 'integer',
        ]);

        $validIds = $proyecto->obras()->pluck('id')->all();
        $orden = 1;

        foreach ($validated['ordered_ids'] as $id) {
            if (in_array((int) $id, $validIds, true)) {
                ProyectoObra::where('id', (int) $id)
                    ->where('proyecto_id', $proyecto->id)
                    ->update(['orden' => $orden++]);
            }
        }

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return redirect()
            ->route('admin.proyectos.show', ['proyecto' => $proyecto, 'tab' => 'repertorio'])
            ->with('success', 'Orden del repertorio actualizado.');
    }

    public function destroy(Proyecto $proyecto, ProyectoObra $obra)
    {
        abort_if($obra->proyecto_id !== $proyecto->id, 404);

        $titulo = $obra->titulo;
        $obra->delete();

        return redirect()
            ->route('admin.proyectos.show', ['proyecto' => $proyecto, 'tab' => 'repertorio'])
            ->with('success', "Obra '{$titulo}' eliminada del proyecto.");
    }

    public function storeParte(Request $request, Proyecto $proyecto, ProyectoObra $obra)
    {
        abort_if($obra->proyecto_id !== $proyecto->id, 404);

        $validated = $request->validate([
            'instrumento' => 'required|string|max:80',
            'notas' => 'nullable|string|max:255',
            'archivo' => 'required|file|mimes:pdf|max:30720',
        ]);

        $base = "proyectos/{$proyecto->slug}/partes-instrumento";
        $filename = Str::slug($obra->titulo . '-' . $validated['instrumento']) . '-' . time() . '.pdf';
        $path = $request->file('archivo')->storeAs($base, $filename, 'local');

        $obra->partes()->updateOrCreate(
            ['instrumento' => trim($validated['instrumento'])],
            [
                'archivo_path' => $path,
                'notas' => $validated['notas'] ?? null,
            ]
        );

        return redirect()
            ->route('admin.proyectos.show', ['proyecto' => $proyecto, 'tab' => 'repertorio'])
            ->with('success', "Parte '{$validated['instrumento']}' cargada para '{$obra->titulo}'.");
    }

    public function separarPartes(Proyecto $proyecto, ProyectoObra $obra, PartesPdfSplitterService $splitter)
    {
        abort_if($obra->proyecto_id !== $proyecto->id, 404);

        $result = $splitter->splitForObra($proyecto, $obra);

        if (!$result['ok']) {
            return redirect()
                ->route('admin.proyectos.show', ['proyecto' => $proyecto, 'tab' => 'repertorio'])
                ->with('error', "No se pudieron separar las partes de '{$obra->titulo}': " . ($result['error'] ?? 'Error desconocido'));
        }

        $lista = implode(', ', $result['instruments']);

        return redirect()
            ->route('admin.proyectos.show', ['proyecto' => $proyecto, 'tab' => 'repertorio'])
            ->with('success', "Se extrajeron {$result['count']} partes individuales para '{$obra->titulo}': {$lista}.");
    }

    public function destroyParte(Proyecto $proyecto, ProyectoObraParte $parte)
    {
        abort_if($parte->obra->proyecto_id !== $proyecto->id, 404);

        $instrumento = $parte->instrumento;
        $parte->delete();

        return redirect()
            ->route('admin.proyectos.show', ['proyecto' => $proyecto, 'tab' => 'repertorio'])
            ->with('success', "Parte '{$instrumento}' eliminada.");
    }

    public function servirArchivo(Request $request, Proyecto $proyecto, ProyectoObra $obra, string $tipo)
    {
        abort_if($obra->proyecto_id !== $proyecto->id, 404);

        if ($tipo === 'full_score') {
            abort_unless(
                $request->user()->canAccessFullScore(),
                403,
                'El Full Score (partitura completa) es de acceso exclusivo para el Director o Administrador.'
            );
            $path = $obra->full_score_path;
            $filename = Str::slug($obra->titulo) . '-full-score.pdf';
        } elseif ($tipo === 'partes') {
            $path = $obra->partes_general_path;
            $filename = Str::slug($obra->titulo) . '-partes.pdf';
        } elseif ($tipo === 'audio') {
            $path = $obra->audio_path;
            $filename = Str::slug($obra->titulo) . '.mp3';
        } else {
            abort(404);
        }

        abort_if(!$path || !Storage::disk('local')->exists($path), 404, 'Archivo no encontrado.');

        $fullPath = Storage::disk('local')->path($path);

        if ($request->boolean('download')) {
            return response()->download($fullPath, $filename);
        }

        return response()->file($fullPath, [
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }

    public function servirParte(Request $request, Proyecto $proyecto, ProyectoObraParte $parte)
    {
        abort_if($parte->obra->proyecto_id !== $proyecto->id, 404);
        abort_if(!$parte->archivo_path || !Storage::disk('local')->exists($parte->archivo_path), 404);

        $fullPath = Storage::disk('local')->path($parte->archivo_path);
        $filename = Str::slug($parte->obra->titulo . '-' . $parte->instrumento) . '.pdf';

        if ($request->boolean('download')) {
            return response()->download($fullPath, $filename);
        }

        return response()->file($fullPath, [
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }
}
