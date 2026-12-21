<?php

namespace App\Http\Controllers;

use App\Models\ProyectoMusico;
use App\Models\ProyectoObra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MusicoPortalController extends Controller
{
    public function show(string $token)
    {
        $musico = $this->resolveMusico($token);

        // Registrar acceso para trazabilidad en el panel admin
        $musico->increment('accesos_count');
        $musico->forceFill(['ultimo_acceso_at' => now()])->save();

        $proyecto = $musico->proyecto()->with(['obras' => fn ($q) => $q->where('activa', true)->orderBy('orden')->orderBy('id'), 'obras.partes'])->firstOrFail();

        // Armar repertorio personalizado para este músico (NUNCA exponer Full Score ni pagos)
        $repertorio = $proyecto->obras->map(function (ProyectoObra $obra) use ($musico) {
            $parte = $obra->resolverParteParaMusico($musico);

            return [
                'id' => $obra->id,
                'orden' => $obra->orden,
                'titulo' => $obra->titulo,
                'tipo' => $obra->tipo,
                'tipo_label' => $obra->tipo_label,
                'tonalidad' => $obra->tonalidad,
                'notas' => $obra->notas,
                'tiene_audio' => $obra->audio_path && Storage::disk('local')->exists($obra->audio_path),
                'audio_url' => $obra->audio_path
                    ? route('musico.audio', ['token' => $musico->magic_token, 'obra' => $obra->id])
                    : null,
                'tiene_parte' => $parte !== null && Storage::disk('local')->exists($parte['path']),
                'parte_label' => $parte['label'] ?? null,
                'parte_notas' => $parte['notas'] ?? null,
                'parte_ver_url' => $parte
                    ? route('musico.parte', ['token' => $musico->magic_token, 'obra' => $obra->id])
                    : null,
                'parte_descargar_url' => $parte
                    ? route('musico.parte', ['token' => $musico->magic_token, 'obra' => $obra->id, 'download' => 1])
                    : null,
            ];
        });

        // Datos seguros del músico (sin honorarios ni estado de pago)
        $musicoSeguro = [
            'nombre' => $musico->nombre,
            'instrumento' => $musico->instrumento,
            'parte_asignada' => $musico->parte_asignada ?: $musico->instrumento,
            'estado_confirmacion' => $musico->estado_confirmacion,
        ];

        return view('musico.portal', compact('proyecto', 'musicoSeguro', 'repertorio'));
    }

    public function audio(string $token, ProyectoObra $obra)
    {
        $musico = $this->resolveMusico($token);
        abort_if($obra->proyecto_id !== $musico->proyecto_id, 404);
        abort_if(!$obra->audio_path || !Storage::disk('local')->exists($obra->audio_path), 404);

        $fullPath = Storage::disk('local')->path($obra->audio_path);
        $filename = Str::slug($obra->titulo) . '.mp3';

        return response()->file($fullPath, [
            'Content-Type' => 'audio/mpeg',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }

    public function parte(Request $request, string $token, ProyectoObra $obra)
    {
        $musico = $this->resolveMusico($token);
        abort_if($obra->proyecto_id !== $musico->proyecto_id, 404);

        $obra->load('partes');
        $parte = $obra->resolverParteParaMusico($musico);

        abort_if(!$parte || !Storage::disk('local')->exists($parte['path']), 404, 'Partitura no disponible.');

        $fullPath = Storage::disk('local')->path($parte['path']);
        $filename = Str::slug($obra->titulo . '-' . ($parte['label'] ?? 'parte')) . '.pdf';

        if ($request->boolean('download')) {
            return response()->download($fullPath, $filename);
        }

        return response()->file($fullPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }

    private function resolveMusico(string $token): ProyectoMusico
    {
        $musico = ProyectoMusico::with('partesAsignadas')
            ->where('magic_token', $token)
            ->firstOrFail();

        abort_unless($musico->magic_link_activo, 403, 'Este enlace de acceso ha sido desactivado por la administración.');

        return $musico;
    }
}
