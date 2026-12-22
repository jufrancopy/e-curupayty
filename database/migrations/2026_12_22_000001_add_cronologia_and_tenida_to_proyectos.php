<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('proyectos', function (Blueprint $table) {
            $table->string('tenida_hombres')->nullable()->after('vestimenta');
            $table->string('tenida_mujeres')->nullable()->after('tenida_hombres');
            $table->text('cronologia')->nullable()->after('tenida_mujeres');
        });

        // Precargar Tenida y Cronología oficial en Navidad IPS (2026)
        DB::table('proyectos')
            ->where('slug', 'navidad-ips-2026')
            ->update([
                'hora_prueba_sonido' => '19:00 hs',
                'tenida_hombres' => 'Camisa, pantalón, media y zapatos negros',
                'tenida_mujeres' => 'Vestidos negros',
                'vestimenta' => 'Gala negra (Hombres: camisa, pantalón, media y zapatos negros · Mujeres: vestidos negros)',
                'cronologia' => "17:00 hs | Ensayamos en el 8vo piso\n18:00 hs | Ensamblamos con el vocalista\n19:00 hs | Prueba de sonido\n20:00 hs | Concierto",
            ]);
    }

    public function down(): void
    {
        Schema::table('proyectos', function (Blueprint $table) {
            $table->dropColumn(['tenida_hombres', 'tenida_mujeres', 'cronologia']);
        });
    }
};
