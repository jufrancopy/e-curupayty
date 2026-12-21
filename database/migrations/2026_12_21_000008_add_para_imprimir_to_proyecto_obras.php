<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('proyecto_obras', function (Blueprint $table) {
            $table->boolean('para_imprimir')->default(true)->after('activa');
        });
    }

    public function down(): void
    {
        Schema::table('proyecto_obras', function (Blueprint $table) {
            $table->dropColumn('para_imprimir');
        });
    }
};
