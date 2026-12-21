<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('proyecto_tecnica_items', function (Blueprint $table) {
            $table->boolean('tecnico_tiene_microfono')->nullable()->after('notas');
            $table->string('tecnico_nota', 255)->nullable()->after('tecnico_tiene_microfono');
            $table->timestamp('tecnico_actualizado_at')->nullable()->after('tecnico_nota');
        });
    }

    public function down(): void
    {
        Schema::table('proyecto_tecnica_items', function (Blueprint $table) {
            $table->dropColumn(['tecnico_tiene_microfono', 'tecnico_nota', 'tecnico_actualizado_at']);
        });
    }
};
