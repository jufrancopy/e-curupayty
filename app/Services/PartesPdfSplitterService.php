<?php

namespace App\Services;

use App\Models\Proyecto;
use App\Models\ProyectoObra;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PartesPdfSplitterService
{
    /**
     * Splits an obra's consolidated partes_general_path PDF into individual
     * per-instrument PDFs and registers them as ProyectoObraParte records.
     *
     * @return array{ok: bool, count: int, instruments: array<string>, error?: string}
     */
    public function splitForObra(Proyecto $proyecto, ProyectoObra $obra): array
    {
        if (!$obra->partes_general_path || !Storage::disk('local')->exists($obra->partes_general_path)) {
            return ['ok' => false, 'count' => 0, 'instruments' => [], 'error' => 'La obra no tiene un PDF consolidado de Partes cargado.'];
        }

        $inputFullPath = Storage::disk('local')->path($obra->partes_general_path);
        $tempDir = storage_path('app/private/tmp-split-' . $obra->id . '-' . time());
        $scriptPath = base_path('scripts/split_partes_pdf.py');

        try {
            $result = Process::timeout(60)->run(['python3', $scriptPath, $inputFullPath, $tempDir]);

            $output = trim($result->output());
            $decoded = json_decode($output, true);

            if (!$result->successful() || !is_array($decoded) || empty($decoded['ok'])) {
                $err = $decoded['error'] ?? ($result->errorOutput() ?: 'No se pudo procesar el PDF (verificá que python3 + pymupdf o pypdf estén instalados en el servidor).');
                return ['ok' => false, 'count' => 0, 'instruments' => [], 'error' => $err];
            }

            $slugObra = Str::slug($obra->titulo);
            $baseDest = "proyectos/{$proyecto->slug}/partes-instrumento";
            $instruments = [];

            foreach ($decoded['parts'] as $part) {
                $tempFile = "{$tempDir}/{$part['filename']}";
                if (!File::exists($tempFile)) {
                    continue;
                }

                $destPath = "{$baseDest}/{$slugObra}-{$part['slug']}.pdf";
                Storage::disk('local')->put($destPath, File::get($tempFile));

                $obra->partes()->updateOrCreate(
                    ['instrumento' => $part['instrumento']],
                    ['archivo_path' => $destPath]
                );

                $instruments[] = $part['instrumento'];
            }

            return [
                'ok' => true,
                'count' => count($instruments),
                'instruments' => $instruments,
            ];
        } finally {
            if (File::isDirectory($tempDir)) {
                File::deleteDirectory($tempDir);
            }
        }
    }

    /**
     * Merges an ordered list of absolute PDF paths into a single PDF file.
     *
     * @param  array<string>  $inputPaths
     * @return array{ok: bool, output?: string, pages?: int, files?: int, error?: string}
     */
    public function mergePdfs(array $inputPaths, string $outputFullPath): array
    {
        if (empty($inputPaths)) {
            return ['ok' => false, 'error' => 'No hay archivos PDF disponibles para unir.'];
        }

        $scriptPath = base_path('scripts/merge_pdfs.py');
        $cmd = array_merge(['python3', $scriptPath, $outputFullPath], array_values($inputPaths));
        $result = Process::timeout(90)->run($cmd);

        $decoded = json_decode(trim($result->output()), true);

        if (!$result->successful() || !is_array($decoded) || empty($decoded['ok']) || !File::exists($outputFullPath)) {
            $err = $decoded['error'] ?? ($result->errorOutput() ?: 'No se pudieron unir los PDFs (verificá que python3 + pypdf estén instalados).');
            return ['ok' => false, 'error' => $err];
        }

        return [
            'ok' => true,
            'output' => $outputFullPath,
            'files' => $decoded['files'] ?? count($inputPaths),
            'pages' => $decoded['pages'] ?? 0,
        ];
    }
}
