<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class ProyectoMusico extends Model
{
    use HasFactory;

    protected $table = 'proyecto_musicos';

    protected $fillable = [
        'proyecto_id',
        'nombre',
        'instrumento',
        'parte_asignada',
        'telefono',
        'email',
        'estado_confirmacion',
        'honorario_gs',
        'estado_pago',
        'notas_pago',
        'magic_token',
        'magic_link_activo',
        'ultimo_acceso_at',
        'accesos_count',
    ];

    protected function casts(): array
    {
        return [
            'honorario_gs' => 'integer',
            'magic_link_activo' => 'boolean',
            'ultimo_acceso_at' => 'datetime',
            'accesos_count' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (ProyectoMusico $musico) {
            if (empty($musico->magic_token)) {
                $musico->magic_token = Str::random(40);
            }
            if (empty($musico->parte_asignada)) {
                $musico->parte_asignada = $musico->instrumento;
            }
        });
    }

    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(Proyecto::class);
    }

    public function partesAsignadas(): BelongsToMany
    {
        return $this->belongsToMany(
            ProyectoObraParte::class,
            'proyecto_musico_obra_parte',
            'proyecto_musico_id',
            'proyecto_obra_parte_id'
        )->withTimestamps();
    }

    public function getMagicUrlAttribute(): string
    {
        return route('musico.portal', ['token' => $this->magic_token]);
    }

    public function getWhatsappUrlAttribute(): string
    {
        $proyecto = $this->proyecto;
        $fecha = $proyecto ? $proyecto->fecha_formateada : '';
        $hora = $proyecto && $proyecto->hora ? " a las {$proyecto->hora}" : '';

        $mensaje = "Hola {$this->nombre} 🎻✨\n\n"
            . "Te comparto tu acceso personal para el proyecto *{$proyecto->nombre}* (Ensamble Curupayty).\n"
            . ($fecha ? "📅 {$fecha}{$hora}\n" : '')
            . "🎼 Tu parte asignada: *{$this->parte_asignada}*\n\n"
            . "Ingresá desde este enlace mágico para escuchar los audios de referencia, leer/descargar tus partituras y ver los detalles técnicos:\n"
            . "{$this->magic_url}\n\n"
            . "¡Nos vemos en el escenario! 🎶";

        $encoded = rawurlencode($mensaje);
        $digits = preg_replace('/\D+/', '', (string) $this->telefono);

        if ($digits !== '') {
            // Normalize Paraguay local numbers starting with 09... to 5959...
            if (str_starts_with($digits, '0')) {
                $digits = '595' . substr($digits, 1);
            }
            return "https://wa.me/{$digits}?text={$encoded}";
        }

        return "https://api.whatsapp.com/send?text={$encoded}";
    }
}
