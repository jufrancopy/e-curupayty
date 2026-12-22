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
        'tech_token',
        'presentadora_token',
        'presentadora_nombre',
        'presentadora_telefono',
        'estado',
        'descripcion',
        'hora_prueba_sonido',
        'vestimenta',
        'tenida_hombres',
        'tenida_mujeres',
        'cronologia',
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
            if (empty($proyecto->tech_token)) {
                $proyecto->tech_token = Str::random(40);
            }
            if (empty($proyecto->presentadora_token)) {
                $proyecto->presentadora_token = Str::random(40);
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

    public function tecnicaItems(): HasMany
    {
        return $this->hasMany(ProyectoTecnicaItem::class)->orderBy('canal')->orderBy('id');
    }

    public function getTechMagicUrlAttribute(): string
    {
        if (empty($this->tech_token)) {
            $this->forceFill(['tech_token' => Str::random(40)])->save();
        }

        return route('tecnico.portal', ['token' => $this->tech_token]);
    }

    public function getTechWhatsappUrlAttribute(): string
    {
        $fecha = $this->fecha_formateada;
        $hora = $this->hora ? " · {$this->hora}" : '';
        $prueba = $this->hora_prueba_sonido ? "\n🎛️ Prueba de sonido: {$this->hora_prueba_sonido}" : '';
        $mics = $this->tecnicaItems->where('requiere_microfono', true)->sum('cantidad');
        $dis = $this->tecnicaItems->where('requiere_di', true)->sum('cantidad');

        $mensaje = "Hola" . ($this->contacto_tecnico ? " {$this->contacto_tecnico}" : " equipo técnico") . " 🎛️🎙️\n\n"
            . "Te comparto la *Planilla Técnica y de Microfonía (Input List)* para el proyecto *{$this->nombre}*.\n"
            . "📅 {$fecha}{$hora}{$prueba}\n"
            . "🎙️ Instrumentos microfoneados: *{$mics}* · Cajas DI: *{$dis}*\n\n"
            . "Podés ver el detalle canal por canal, ubicación en escenario, requerimientos y orden del repertorio aquí:\n"
            . "{$this->tech_magic_url}";

        $encoded = rawurlencode($mensaje);
        $digits = preg_replace('/\D+/', '', (string) $this->telefono_tecnico);

        if ($digits !== '') {
            if (str_starts_with($digits, '0')) {
                $digits = '595' . substr($digits, 1);
            }
            return "https://wa.me/{$digits}?text={$encoded}";
        }

        return "https://api.whatsapp.com/send?text={$encoded}";
    }

    public function getPresentadoraMagicUrlAttribute(): string
    {
        if (empty($this->presentadora_token)) {
            $this->forceFill(['presentadora_token' => Str::random(40)])->save();
        }

        return route('presentadora.portal', ['token' => $this->presentadora_token]);
    }

    public function getPresentadoraWhatsappUrlAttribute(): string
    {
        $fecha = $this->fecha_formateada;
        $hora = $this->hora ? " · {$this->hora}" : '';
        $saludo = $this->presentadora_nombre ? "Hola {$this->presentadora_nombre}" : "Hola";

        $mensaje = "{$saludo} 🎤✨\n\n"
            . "Te comparto tu enlace mágico de *Conducción / Guion* para el proyecto *{$this->nombre}*.\n"
            . "📅 {$fecha}{$hora}\n\n"
            . "Desde aquí podés ver el orden actualizado de los temas, indicar en qué momentos hacés tu intervención, redactar tu discurso para cada obra y exportar el guion final en orden:\n"
            . "{$this->presentadora_magic_url}";

        $encoded = rawurlencode($mensaje);
        $digits = preg_replace('/\D+/', '', (string) $this->presentadora_telefono);

        if ($digits !== '') {
            if (str_starts_with($digits, '0')) {
                $digits = '595' . substr($digits, 1);
            }
            return "https://wa.me/{$digits}?text={$encoded}";
        }

        return "https://api.whatsapp.com/send?text={$encoded}";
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

        return url('storage/' . ltrim($this->flyer_path, '/'));
    }

    /**
     * Parse multiline cronologia ("17:00 hs | Ensayamos en el 8vo piso") into structured rows.
     *
     * @return array<int, array{hora: string, actividad: string}>
     */
    public function getCronologiaItemsAttribute(): array
    {
        if (empty($this->cronologia)) {
            return [];
        }

        $items = [];
        foreach (preg_split('/\r\n|\r|\n/', trim($this->cronologia)) as $line) {
            $line = ltrim(trim($line), "*•- ");
            if ($line === '') {
                continue;
            }
            if (str_contains($line, '|')) {
                [$hora, $actividad] = array_map('trim', explode('|', $line, 2));
                $items[] = ['hora' => $hora, 'actividad' => $actividad];
            } elseif (preg_match('/^(\d{1,2}:\d{2}\s*(?:hs|h)?)\s*[:\-–]\s*(.+)$/i', $line, $m)) {
                $items[] = ['hora' => trim($m[1]), 'actividad' => trim($m[2])];
            } else {
                $items[] = ['hora' => '', 'actividad' => $line];
            }
        }

        return $items;
    }

    public static function formatGs(int|float|null $amount): string
    {
        return number_format((float) ($amount ?? 0), 0, ',', '.') . ' Gs';
    }
}
