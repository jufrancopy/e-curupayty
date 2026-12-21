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
            $table->string('presentadora_token', 64)->nullable()->unique()->after('tech_token');
            $table->string('presentadora_nombre', 140)->nullable()->after('presentadora_token');
            $table->string('presentadora_telefono', 40)->nullable()->after('presentadora_nombre');
        });

        DB::table('proyectos')->whereNull('presentadora_token')->orderBy('id')->chunk(50, function ($rows) {
            foreach ($rows as $row) {
                DB::table('proyectos')->where('id', $row->id)->update([
                    'presentadora_token' => Str::random(40),
                ]);
            }
        });

        Schema::table('proyecto_obras', function (Blueprint $table) {
            $table->boolean('activa')->default(true)->after('orden');
            $table->string('frecuencia_discurso', 40)->default('sin_discurso')->after('notas');
            $table->text('discurso_presentadora')->nullable()->after('frecuencia_discurso');
        });
    }

    public function down(): void
    {
        Schema::table('proyecto_obras', function (Blueprint $table) {
            $table->dropColumn(['activa', 'frecuencia_discurso', 'discurso_presentadora']);
        });

        Schema::table('proyectos', function (Blueprint $table) {
            $table->dropColumn(['presentadora_token', 'presentadora_nombre', 'presentadora_telefono']);
        });
    }
};
