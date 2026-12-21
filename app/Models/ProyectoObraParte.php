<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ProyectoObraParte extends Model
{
    use HasFactory;

    protected $table = 'proyecto_obra_partes';

    protected $fillable = [
        'proyecto_obra_id',
        'instrumento',
        'archivo_path',
        'notas',
    ];

    public function obra(): BelongsTo
    {
        return $this->belongsTo(ProyectoObra::class, 'proyecto_obra_id');
    }

    public function musicos(): BelongsToMany
    {
        return $this->belongsToMany(
            ProyectoMusico::class,
            'proyecto_musico_obra_parte',
            'proyecto_obra_parte_id',
            'proyecto_musico_id'
        )->withTimestamps();
    }
}
