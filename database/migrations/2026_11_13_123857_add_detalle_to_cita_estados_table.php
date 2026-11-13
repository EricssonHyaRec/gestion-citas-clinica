<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('cita_estados', function (Blueprint $table) {
            $table->string('detalle')->nullable()->after('estado'); // p. ej. "cupo 3 → 8" al reprogramar
        });
    }

    public function down(): void
    {
        Schema::table('cita_estados', function (Blueprint $table) {
            $table->dropColumn('detalle');
        });
    }
};
