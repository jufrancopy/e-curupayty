<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Dejar en blanco los modelos precargados de micrófono para que los detalle el técnico
        DB::table('proyecto_tecnica_items')->update([
            'tipo_microfono' => null,
        ]);
    }

    public function down(): void
    {
        // No-op
    }
};
