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

    protected $fillable = [
        'proyecto_id',
        'orden',
        'titulo',
        'tipo',
        'tonalidad',
        'arreglista',
        'notas',
        'audio_path',
        'partes_general_path',
        'full_score_path',
    ];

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
     * Resolve the best sheet music PDF for a given musician:
     * 1. Explicitly linked ProyectoObraParte on the musician
     * 2. Matching instrumento/parte_asignada in this obra's partes
     * 3. Fallback to obra's partes_general_path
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

        // 2. Match by parte_asignada or instrumento
        $needle = mb_strtolower(trim($musico->parte_asignada ?: $musico->instrumento));
        if ($needle !== '') {
            $matched = $this->partes->first(function (ProyectoObraParte $parte) use ($needle) {
                $inst = mb_strtolower(trim($parte->instrumento));
                return $parte->archivo_path && (
                    $inst === $needle ||
                    str_contains($inst, $needle) ||
                    str_contains($needle, $inst)
                );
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

        // 3. Fallback to general parts PDF for this obra
        if ($this->partes_general_path) {
            return [
                'tipo' => 'general',
                'parte_id' => null,
                'label' => $musico->parte_asignada ?: $musico->instrumento ?: 'Partes',
                'notas' => 'Cuadernillo de partes del ensamble',
                'path' => $this->partes_general_path,
            ];
        }

        return null;
    }
}
