<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProyectoObra extends Model
{
    use HasFactory;

    protected $table = 'proyecto_obras';

    public const FRECUENCIAS_DISCURSO = [
        'sin_discurso' => 'Sin intervención (continúa directo)',
        'apertura' => 'Apertura / Bienvenida',
        'antes' => 'Antes de la obra',
        'despues' => 'Después de la obra',
        'cierre' => 'Cierre / Despedida',
    ];

    protected $fillable = [
        'proyecto_id',
        'orden',
        'activa',
        'para_imprimir',
        'titulo',
        'tipo',
        'tonalidad',
        'arreglista',
        'notas',
        'frecuencia_discurso',
        'discurso_presentadora',
        'audio_path',
        'partes_general_path',
        'full_score_path',
    ];

    protected function casts(): array
    {
        return [
            'orden' => 'integer',
            'activa' => 'boolean',
            'para_imprimir' => 'boolean',
        ];
    }

    public function getFrecuenciaLabelAttribute(): string
    {
        return self::FRECUENCIAS_DISCURSO[$this->frecuencia_discurso ?? 'sin_discurso'] ?? 'Sin intervención';
    }

    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(Proyecto::class);
    }

    public function partes(): HasMany
    {
        return $this->hasMany(ProyectoObraParte::class, 'proyecto_obra_id')->orderBy('instrumento');
    }

    public function getTipoLabelAttribute(): string
    {
        return $this->tipo === 'instrumental' ? 'Instrumental' : 'Cantado';
    }

    /**
     * Resolve the individual instrument sheet music PDF for a given musician:
     * 1. Explicitly linked ProyectoObraParte on the musician
     * 2. Exact normalized match by parte_asignada or instrumento in this obra's partes
     *
     * IMPORTANT SECURITY RULE: NEVER fall back to $this->partes_general_path (consolidated PDF)
     * so musicians can ONLY access their own instrument part and never other instruments.
     */
    public function resolverParteParaMusico(ProyectoMusico $musico): ?array
    {
        // 1. Explicit pivot association
        $explicit = $musico->partesAsignadas
            ->firstWhere('proyecto_obra_id', $this->id);

        if ($explicit && $explicit->archivo_path) {
            return [
                'tipo' => 'parte',
                'parte_id' => $explicit->id,
                'label' => $explicit->instrumento,
                'notas' => $explicit->notas,
                'path' => $explicit->archivo_path,
            ];
        }

        // 2. Exact normalized match by parte_asignada or instrumento (prevents Violín I matching Violín II)
        $needleSlug = \Illuminate\Support\Str::slug($musico->parte_asignada ?: $musico->instrumento);
        if ($needleSlug !== '') {
            $matched = $this->partes->first(function (ProyectoObraParte $parte) use ($needleSlug) {
                return $parte->archivo_path && \Illuminate\Support\Str::slug($parte->instrumento) === $needleSlug;
            });

            if ($matched) {
                return [
                    'tipo' => 'parte',
                    'parte_id' => $matched->id,
                    'label' => $matched->instrumento,
                    'notas' => $matched->notas,
                    'path' => $matched->archivo_path,
                ];
            }
        }

        return null;
    }
}
