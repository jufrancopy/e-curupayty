<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Proyecto;
use App\Models\ProyectoCosto;
use App\Models\ProyectoMusico;
use App\Models\ProyectoObra;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NavidadIpsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Asegurar rol Director y permisos del módulo Proyectos
        $adminRole = Role::where('name', 'admin')->first();
        $directorRole = Role::firstOrCreate(
            ['name' => 'director'],
            [
                'display_name' => 'Director Musical',
                'description' => 'Dirección artística y acceso a Full Scores (sin acceso a honorarios ni costos)',
            ]
        );

        $proyectosPermissions = [
            ['name' => 'proyectos.ver', 'display_name' => 'Ver proyectos musicales', 'module' => 'Proyectos'],
            ['name' => 'proyectos.gestionar', 'display_name' => 'Crear y editar proyectos, obras y partes', 'module' => 'Proyectos'],
            ['name' => 'proyectos.full_score', 'display_name' => 'Acceder a Full Scores (Director/Admin)', 'module' => 'Proyectos'],
            ['name' => 'proyectos.pagos', 'display_name' => 'Ver y gestionar pagos y costos (Solo Admin)', 'module' => 'Proyectos'],
        ];

        foreach ($proyectosPermissions as $p) {
            $perm = Permission::firstOrCreate(['name' => $p['name']], $p);
            if ($adminRole) {
                $adminRole->permissions()->syncWithoutDetaching([$perm->id]);
            }
            if ($p['name'] !== 'proyectos.pagos') {
                $directorRole->permissions()->syncWithoutDetaching([$perm->id]);
            }
        }

        $adminUser = User::whereHas('roles', fn ($q) => $q->where('name', 'admin'))->first() ?? User::first();

        // 2. Flyer (priorizar el flyer real fuentes/flye.webp si existe)
        $fuentesDir = base_path('fuentes');
        $flyerPath = null;
        $flyerCandidates = [
            ['src' => "{$fuentesDir}/flye.webp", 'dest' => 'proyectos/flyers/navidad-ips-2026.webp'],
            ['src' => "{$fuentesDir}/flyer.webp", 'dest' => 'proyectos/flyers/navidad-ips-2026.webp'],
            ['src' => "{$fuentesDir}/flyer-navidad-ips-2026.jpg", 'dest' => 'proyectos/flyers/navidad-ips-2026.jpg'],
        ];
        foreach ($flyerCandidates as $fc) {
            if (File::exists($fc['src'])) {
                Storage::disk('public')->put($fc['dest'], File::get($fc['src']));
                $flyerPath = $fc['dest'];
                break;
            }
        }
        if (!$flyerPath) {
            foreach (['proyectos/flyers/navidad-ips-2026.webp', 'proyectos/flyers/navidad-ips-2026.jpg', 'proyectos/flyers/navidad-ips-2026.png'] as $candidate) {
                if (Storage::disk('public')->exists($candidate)) {
                    $flyerPath = $candidate;
                    break;
                }
            }
        }

        // 3. Crear Proyecto: Navidad IPS (2026)
        $proyecto = Proyecto::updateOrCreate(
            ['slug' => 'navidad-ips-2026'],
            [
                'nombre' => 'Navidad IPS (2026)',
                'subtitulo' => 'Concierto de Villancicos — Ensamble Curupayty',
                'fecha' => '2026-12-22',
                'hora' => '20:00 hs',
                'lugar' => 'IPS — Auditorio / Sede Central',
                'direccion' => 'Asunción, Paraguay',
                'flyer_path' => $flyerPath,
                'estado' => 'confirmado',
                'descripcion' => 'Concierto especial de villancicos tradicionales, internacionales y paraguayos interpretado por el Ensamble Curupayty (cuerdas, flautas y voz solista).',
                'hora_prueba_sonido' => '18:00 hs (puntual)',
                'vestimenta' => 'Gala negra formal con detalle navideño sutil (dorado o bordó)',
                'contacto_tecnico' => 'Paul (Music Hall — Sonido)',
                'telefono_tecnico' => null,
                'rider_tecnico' => "• Sonido integral provisto por Paul de Music Hall.\n• Micrófonos condensadores para cuerdas (3 Violines, 1 Viola, 1 Cello, 1 Contrabajo).\n• 2 micrófonos para Flautas traversas.\n• 1 micrófono vocal inalámbrico/condensador para Voz solista (José Belotto).\n• 9 sillas sin apoyabrazos + 9 atriles con luz individual.\n• Monitoreo de piso (retornos) balanceado para cuerdas y voz.",
                'notas_tecnicas' => 'Llegar con 20 minutos de antelación a la prueba de sonido para afinación en 440 Hz y chequeo de micrófonos por sección.',
                'notas_musicos' => 'Por favor descargar y estudiar las partituras y escuchar los audios MP3 de referencia antes del ensayo general. Confirmar asistencia por WhatsApp.',
                'created_by' => $adminUser?->id,
            ]
        );

        // 4. Importar archivos de fuentes/ al almacenamiento privado de Laravel
        $fuentesDir = base_path('fuentes');
        $repertorio = [
            [
                'orden' => 1,
                'titulo' => 'Campanas de Belén',
                'tipo' => 'cantado',
                'tonalidad' => 'F',
                'partes_match' => 'Campanas de Belen',
                'mp3_match' => 'Campanas de Belen',
                'full_match' => 'Campanas de Belen',
            ],
            [
                'orden' => 2,
                'titulo' => 'Dos trocitos de madera',
                'tipo' => 'cantado',
                'tonalidad' => 'G a A',
                'partes_match' => 'Dos trocitos de madera',
                'mp3_match' => 'Dos trocitos de madera',
                'full_match' => 'Dos trocitos de madera',
            ],
            [
                'orden' => 3,
                'titulo' => 'Dulce María',
                'tipo' => 'cantado',
                'tonalidad' => 'G',
                'partes_match' => 'Dulce Maria',
                'mp3_match' => 'Dulce Maria',
                'full_match' => 'Dulce Maria',
            ],
            [
                'orden' => 4,
                'titulo' => 'Dulce espera',
                'tipo' => 'cantado',
                'tonalidad' => 'C#m',
                'partes_match' => null,
                'mp3_match' => null,
                'full_match' => 'Dulce espera',
            ],
            [
                'orden' => 5,
                'titulo' => 'Feliz Navidad (Versión Bublé)',
                'tipo' => 'cantado',
                'tonalidad' => null,
                'partes_match' => 'Feliz Navidad',
                'mp3_match' => 'Feliz Navidad',
                'full_match' => 'Feliz Navidad',
            ],
            [
                'orden' => 6,
                'titulo' => 'Ha nacido en Belén (Niño Dios)',
                'tipo' => 'cantado',
                'tonalidad' => null,
                'partes_match' => 'Ha nacido en Belen',
                'mp3_match' => 'Ha nacido en Belen',
                'full_match' => 'Ha nacido el Ni',
            ],
            [
                'orden' => 7,
                'titulo' => 'Jingle Bells',
                'tipo' => 'cantado',
                'tonalidad' => 'D',
                'partes_match' => 'Jingle Bells',
                'mp3_match' => 'Jingle Bells',
                'full_match' => null,
            ],
            [
                'orden' => 8,
                'titulo' => 'Los peces en el río',
                'tipo' => 'cantado',
                'tonalidad' => 'Gm',
                'partes_match' => 'Los peces en el rio',
                'mp3_match' => 'Los peces en el rio',
                'full_match' => 'Los peces en el rio',
            ],
            [
                'orden' => 9,
                'titulo' => 'Más allá',
                'tipo' => 'cantado',
                'tonalidad' => null,
                'partes_match' => 'Mas all',
                'mp3_match' => 'Mas all',
                'full_match' => 'Mas all',
            ],
            [
                'orden' => 10,
                'titulo' => 'Navidad del Paraguay',
                'tipo' => 'cantado',
                'tonalidad' => null,
                'partes_match' => 'Navidad del Paraguay',
                'mp3_match' => 'Navidad del Paraguay',
                'full_match' => 'Navidad del Paraguay',
            ],
            [
                'orden' => 11,
                'titulo' => 'Noche de Paz',
                'tipo' => 'cantado',
                'tonalidad' => 'G',
                'partes_match' => 'Noche de Paz',
                'mp3_match' => 'Noche de Paz',
                'full_match' => 'Noche de Paz',
            ],
            [
                'orden' => 12,
                'titulo' => 'Popurrí Navideño',
                'tipo' => 'instrumental',
                'tonalidad' => null,
                'partes_match' => 'Popurri',
                'mp3_match' => 'Popurri',
                'full_match' => 'Popurri',
            ],
            [
                'orden' => 13,
                'titulo' => 'Rodolfo el Reno',
                'tipo' => 'instrumental',
                'tonalidad' => null,
                'partes_match' => 'RodolFo_elReno',
                'mp3_match' => 'RodolFo_elReno',
                'full_match' => 'RodolFo_elReno',
            ],
            [
                'orden' => 14,
                'titulo' => 'We Wish You a Merry Christmas',
                'tipo' => 'instrumental',
                'tonalidad' => 'A',
                'partes_match' => 'We wish you a merry christmas',
                'mp3_match' => 'We wish you a merry christmas',
                'full_match' => 'We wish you a merry christmas',
            ],
        ];

        $baseStorage = "proyectos/{$proyecto->slug}";

        foreach ($repertorio as $item) {
            $slugObra = Str::slug($item['titulo']);

            $partesPath = $this->copyMatchedFile(
                "{$fuentesDir}/Partes",
                $item['partes_match'],
                "{$baseStorage}/partes/{$slugObra}-partes.pdf"
            );

            $mp3Path = $this->copyMatchedFile(
                "{$fuentesDir}/Mp3",
                $item['mp3_match'],
                "{$baseStorage}/audio/{$slugObra}.mp3"
            );

            $fullScorePath = $this->copyMatchedFile(
                "{$fuentesDir}/FullScrore",
                $item['full_match'],
                "{$baseStorage}/full-score/{$slugObra}-full-score.pdf"
            );

            ProyectoObra::updateOrCreate(
                [
                    'proyecto_id' => $proyecto->id,
                    'titulo' => $item['titulo'],
                ],
                [
                    'orden' => $item['orden'],
                    'tipo' => $item['tipo'],
                    'tonalidad' => $item['tonalidad'],
                    'audio_path' => $mp3Path,
                    'partes_general_path' => $partesPath,
                    'full_score_path' => $fullScorePath,
                ]
            );
        }

        // 5. Músicos contratados para Navidad IPS (2026)
        $musicos = [
            // Violines (3)
            ['nombre' => 'Maura Mármol', 'instrumento' => 'Violín', 'parte_asignada' => 'Violín', 'honorario_gs' => 150000],
            ['nombre' => 'Alfre García', 'instrumento' => 'Violín', 'parte_asignada' => 'Violín', 'honorario_gs' => 150000],
            ['nombre' => 'Caleb Guzmán', 'instrumento' => 'Violín', 'parte_asignada' => 'Violín', 'honorario_gs' => 150000],
            // Viola (1)
            ['nombre' => 'Francisco Núñez', 'instrumento' => 'Viola', 'parte_asignada' => 'Viola', 'honorario_gs' => 150000],
            // Cello (1)
            ['nombre' => 'Francisco González ("Chaka")', 'instrumento' => 'Cello', 'parte_asignada' => 'Cello', 'honorario_gs' => 150000],
            // Contrabajo (1)
            ['nombre' => 'Christopher Enríquez', 'instrumento' => 'Contrabajo', 'parte_asignada' => 'Contrabajo', 'honorario_gs' => 150000],
            // Flauta (2)
            ['nombre' => 'Iñigo Herrera', 'instrumento' => 'Flauta', 'parte_asignada' => 'Flauta', 'honorario_gs' => 150000],
            ['nombre' => 'Paola Herrera', 'instrumento' => 'Flauta', 'parte_asignada' => 'Flauta', 'honorario_gs' => 150000],
            // Voz (1)
            ['nombre' => 'José Belotto', 'instrumento' => 'Voz', 'parte_asignada' => 'Voz', 'honorario_gs' => 200000],
        ];

        foreach ($musicos as $m) {
            ProyectoMusico::updateOrCreate(
                [
                    'proyecto_id' => $proyecto->id,
                    'nombre' => $m['nombre'],
                ],
                [
                    'instrumento' => $m['instrumento'],
                    'parte_asignada' => $m['parte_asignada'],
                    'estado_confirmacion' => 'confirmado',
                    'honorario_gs' => $m['honorario_gs'],
                    'estado_pago' => 'pendiente',
                    'magic_link_activo' => true,
                ]
            );
        }

        // 6. Otros Costos de Producción — Sonido cubierto por Paul de Music Hall (2.000.000 Gs)
        ProyectoCosto::updateOrCreate(
            [
                'proyecto_id' => $proyecto->id,
                'concepto' => 'Servicio de Sonido y Equipos de Audio',
            ],
            [
                'categoria' => 'sonido',
                'proveedor' => 'Paul de Music Hall',
                'monto_gs' => 2000000,
                'estado' => 'cubierto',
                'notas' => 'Sonido completo cubierto para el concierto Navidad IPS (2026).',
            ]
        );
    }

    private function copyMatchedFile(string $sourceDir, ?string $needle, string $destRelativePath): ?string
    {
        if (!$needle || !File::isDirectory($sourceDir)) {
            return null;
        }

        $files = File::files($sourceDir);
        $needleLower = mb_strtolower($needle);

        foreach ($files as $file) {
            $filename = $file->getFilename();
            if (str_contains(mb_strtolower($filename), $needleLower)) {
                Storage::disk('local')->put($destRelativePath, File::get($file->getPathname()));
                return $destRelativePath;
            }
        }

        return null;
    }
}
