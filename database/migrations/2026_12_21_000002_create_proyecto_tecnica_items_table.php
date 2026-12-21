<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('proyectos', function (Blueprint $table) {
            $table->string('tech_token', 64)->nullable()->unique()->after('flyer_path');
        });

        // Backfill tech_token for existing projects
        DB::table('proyectos')->whereNull('tech_token')->orderBy('id')->chunk(50, function ($rows) {
            foreach ($rows as $row) {
                DB::table('proyectos')->where('id', $row->id)->update([
                    'tech_token' => Str::random(40),
                ]);
            }
        });

        Schema::create('proyecto_tecnica_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyecto_id')->constrained('proyectos')->cascadeOnDelete();
            $table->unsignedInteger('canal')->default(1);
            $table->string('instrumento', 120);
            $table->string('musico_nombre', 140)->nullable();
            $table->unsignedInteger('cantidad')->default(1);
            $table->boolean('requiere_microfono')->default(true);
            $table->string('tipo_microfono', 140)->nullable();
            $table->boolean('requiere_di')->default(false);
            $table->boolean('requiere_retorno')->default(true);
            $table->boolean('requiere_atril')->default(true);
            $table->boolean('requiere_silla')->default(true);
            $table->string('ubicacion_escenario', 120)->nullable();
            $table->string('notas', 300)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proyecto_tecnica_items');

        Schema::table('proyectos', function (Blueprint $table) {
            $table->dropColumn('tech_token');
        });
    }
};
