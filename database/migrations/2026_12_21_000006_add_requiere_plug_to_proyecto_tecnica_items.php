<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('proyecto_tecnica_items', function (Blueprint $table) {
            $table->boolean('requiere_plug')->default(false)->after('requiere_di');
        });

        // Activar Plug automáticamente en canales de Piano / Teclado
        DB::table('proyecto_tecnica_items')
            ->whereRaw('LOWER(instrumento) LIKE ?', ['%piano%'])
            ->orWhereRaw('LOWER(instrumento) LIKE ?', ['%teclado%'])
            ->update(['requiere_plug' => true]);
    }

    public function down(): void
    {
        Schema::table('proyecto_tecnica_items', function (Blueprint $table) {
            $table->dropColumn('requiere_plug');
        });
    }
};
