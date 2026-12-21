<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProyectoCosto extends Model
{
    use HasFactory;

    protected $table = 'proyecto_costos';

    public const CATEGORIAS = [
        'sonido' => ['label' => 'Sonido', 'icon' => 'fa-volume-high'],
        'luces' => ['label' => 'Luces / Iluminación', 'icon' => 'fa-lightbulb'],
        'escenografia' => ['label' => 'Escenografía', 'icon' => 'fa-masks-theater'],
        'equipos_audio' => ['label' => 'Equipos de Audio', 'icon' => 'fa-microphone-lines'],
        'alquiler_sala' => ['label' => 'Alquiler de Sala / Teatro', 'icon' => 'fa-building-columns'],
        'transporte' => ['label' => 'Transporte / Logística', 'icon' => 'fa-truck'],
        'catering' => ['label' => 'Catering / Hidratación', 'icon' => 'fa-mug-hot'],
        'difusion' => ['label' => 'Difusión / Flyer / Prensa', 'icon' => 'fa-bullhorn'],
        'otros' => ['label' => 'Otros Costos', 'icon' => 'fa-receipt'],
    ];

    protected $fillable = [
        'proyecto_id',
        'categoria',
        'concepto',
        'proveedor',
        'contacto_proveedor',
        'monto_gs',
        'estado',
        'notas',
    ];

    protected function casts(): array
    {
        return [
            'monto_gs' => 'integer',
        ];
    }

    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(Proyecto::class);
    }

    public function getCategoriaLabelAttribute(): string
    {
        return self::CATEGORIAS[$this->categoria]['label'] ?? ucfirst($this->categoria);
    }

    public function getCategoriaIconAttribute(): string
    {
        return self::CATEGORIAS[$this->categoria]['icon'] ?? 'fa-receipt';
    }
}
