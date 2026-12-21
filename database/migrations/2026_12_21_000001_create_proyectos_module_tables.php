<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proyectos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('slug')->unique();
            $table->string('subtitulo')->nullable();
            $table->date('fecha')->nullable();
            $table->string('hora', 20)->nullable();
            $table->string('lugar')->nullable();
            $table->string('direccion')->nullable();
            $table->string('flyer_path')->nullable();
            $table->string('estado', 30)->default('en_preparacion'); // borrador, en_preparacion, confirmado, finalizado, cancelado
            $table->text('descripcion')->nullable();

            // Detalles Técnicos
            $table->string('hora_prueba_sonido', 40)->nullable();
            $table->string('vestimenta')->nullable();
            $table->string('contacto_tecnico')->nullable();
            $table->string('telefono_tecnico', 40)->nullable();
            $table->text('rider_tecnico')->nullable();
            $table->text('notas_tecnicas')->nullable();
            $table->text('notas_musicos')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('proyecto_obras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyecto_id')->constrained('proyectos')->cascadeOnDelete();
            $table->unsignedInteger('orden')->default(1);
            $table->string('titulo');
            $table->string('tipo', 20)->default('cantado'); // cantado, instrumental
            $table->string('tonalidad', 40)->nullable();
            $table->string('arreglista', 120)->nullable();
            $table->text('notas')->nullable();
            $table->string('audio_path')->nullable();          // stored on private/local disk, served via authorized route
            $table->string('partes_general_path')->nullable(); // combined parts PDF (accessible to musicians & admins)
            $table->string('full_score_path')->nullable();     // Full Score PDF (Director / Admin ONLY)
            $table->timestamps();
        });

        Schema::create('proyecto_obra_partes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyecto_obra_id')->constrained('proyecto_obras')->cascadeOnDelete();
            $table->string('instrumento', 80); // e.g., Violín I, Violín II, Viola, Cello, Contrabajo, Flauta, Voz
            $table->string('archivo_path')->nullable();
            $table->string('notas')->nullable();
            $table->timestamps();
        });

        Schema::create('proyecto_musicos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyecto_id')->constrained('proyectos')->cascadeOnDelete();
            $table->string('nombre');
            $table->string('instrumento', 80); // Sección / Instrumento principal
            $table->string('parte_asignada', 80)->nullable(); // Etiqueta de parte en la matriz (ej: Violín, Viola, Flauta, Voz)
            $table->string('telefono', 40)->nullable();
            $table->string('email', 120)->nullable();
            $table->string('estado_confirmacion', 30)->default('confirmado'); // confirmado, pendiente, cancelado

            // Campos financieros (SOLO visibles para Admin)
            $table->unsignedBigInteger('honorario_gs')->default(0);
            $table->string('estado_pago', 30)->default('pendiente'); // pendiente, parcial, pagado
            $table->text('notas_pago')->nullable();

            // Enlace Mágico para WhatsApp
            $table->string('magic_token', 64)->unique();
            $table->boolean('magic_link_activo')->default(true);
            $table->timestamp('ultimo_acceso_at')->nullable();
            $table->unsignedInteger('accesos_count')->default(0);
            $table->timestamps();
        });

        // Pivot opcional para asociar un músico a partes específicas de la matriz de partituras
        Schema::create('proyecto_musico_obra_parte', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyecto_musico_id')->constrained('proyecto_musicos')->cascadeOnDelete();
            $table->foreignId('proyecto_obra_parte_id')->constrained('proyecto_obra_partes')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['proyecto_musico_id', 'proyecto_obra_parte_id'], 'pm_obra_parte_unique');
        });

        // Módulo de Otros Costos (Luces, Sonido, Escenografía, Equipos de Audio, etc.)
        Schema::create('proyecto_costos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyecto_id')->constrained('proyectos')->cascadeOnDelete();
            $table->string('categoria', 40)->default('sonido'); // sonido, luces, escenografia, equipos_audio, transporte, catering, difusion, alquiler_sala, otros
            $table->string('concepto');
            $table->string('proveedor')->nullable();
            $table->string('contacto_proveedor', 80)->nullable();
            $table->unsignedBigInteger('monto_gs')->default(0);
            $table->string('estado', 30)->default('presupuestado'); // presupuestado, cubierto, pendiente, pagado
            $table->text('notas')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proyecto_costos');
        Schema::dropIfExists('proyecto_musico_obra_parte');
        Schema::dropIfExists('proyecto_musicos');
        Schema::dropIfExists('proyecto_obra_partes');
        Schema::dropIfExists('proyecto_obras');
        Schema::dropIfExists('proyectos');
    }
};
