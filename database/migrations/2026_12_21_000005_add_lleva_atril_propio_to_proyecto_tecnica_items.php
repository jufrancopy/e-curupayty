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
            $table->boolean('lleva_atril_propio')->default(false)->after('requiere_atril');
        });

        // Migrar registros que ya tenían "Trae su propio atril" o requiere_atril=false
        DB::table('proyecto_tecnica_items')
            ->where('requiere_atril', false)
            ->orWhere('notas', 'like', '%Trae su propio atril%')
            ->update([
                'lleva_atril_propio' => true,
            ]);

        // Limpiar el texto de nota redundante si solo decía "Trae su propio atril (1)"
        DB::table('proyecto_tecnica_items')
            ->where('notas', 'Trae su propio atril (1)')
            ->update(['notas' => null]);
    }

    public function down(): void
    {
        Schema::table('proyecto_tecnica_items', function (Blueprint $table) {
            $table->dropColumn('lleva_atril_propio');
        });
    }
};
