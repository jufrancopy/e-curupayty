<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProyectoTecnicaItem extends Model
{
    use HasFactory;

    protected $table = 'proyecto_tecnica_items';

    protected $fillable = [
        'proyecto_id',
        'canal',
        'instrumento',
        'musico_nombre',
        'cantidad',
        'requiere_microfono',
        'tipo_microfono',
        'requiere_di',
        'requiere_retorno',
        'requiere_atril',
        'requiere_silla',
        'ubicacion_escenario',
        'notas',
    ];

    protected function casts(): array
    {
        return [
            'canal' => 'integer',
            'cantidad' => 'integer',
            'requiere_microfono' => 'boolean',
            'requiere_di' => 'boolean',
            'requiere_retorno' => 'boolean',
            'requiere_atril' => 'boolean',
            'requiere_silla' => 'boolean',
        ];
    }

    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(Proyecto::class);
    }
}
