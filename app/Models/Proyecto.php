<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Proyecto extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'slug',
        'subtitulo',
        'fecha',
        'hora',
        'lugar',
        'direccion',
        'flyer_path',
        'estado',
        'descripcion',
        'hora_prueba_sonido',
        'vestimenta',
        'contacto_tecnico',
        'telefono_tecnico',
        'rider_tecnico',
        'notas_tecnicas',
        'notas_musicos',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Proyecto $proyecto) {
            if (empty($proyecto->slug)) {
                $base = Str::slug($proyecto->nombre);
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->exists()) {
                    $slug = "{$base}-{$i}";
                    $i++;
                }
                $proyecto->slug = $slug;
            }
        });
    }

    public function creador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function obras(): HasMany
    {
        return $this->hasMany(ProyectoObra::class)->orderBy('orden')->orderBy('id');
    }

    public function musicos(): HasMany
    {
        return $this->hasMany(ProyectoMusico::class)->orderBy('instrumento')->orderBy('nombre');
    }

    public function costos(): HasMany
    {
        return $this->hasMany(ProyectoCosto::class)->orderBy('categoria')->orderBy('id');
    }

    public function getTotalMusicosGsAttribute(): int
    {
        return (int) $this->musicos()->sum('honorario_gs');
    }

    public function getTotalCostosGsAttribute(): int
    {
        return (int) $this->costos()->sum('monto_gs');
    }

    public function getTotalPresupuestoGsAttribute(): int
    {
        return $this->total_musicos_gs + $this->total_costos_gs;
    }

    public function getFechaFormateadaAttribute(): string
    {
        if (!$this->fecha) {
            return 'Fecha a confirmar';
        }

        $dias = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
        $meses = [
            1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
            5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
            9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre',
        ];

        $diaSemana = $dias[$this->fecha->dayOfWeek];
        $mes = $meses[$this->fecha->month];

        return "{$diaSemana} {$this->fecha->day} de {$mes} de {$this->fecha->year}";
    }

    public function getFlyerUrlAttribute(): ?string
    {
        if (!$this->flyer_path) {
            return null;
        }

        return asset('storage/' . ltrim($this->flyer_path, '/'));
    }

    public static function formatGs(int|float|null $amount): string
    {
        return number_format((float) ($amount ?? 0), 0, ',', '.') . ' Gs';
    }
}
