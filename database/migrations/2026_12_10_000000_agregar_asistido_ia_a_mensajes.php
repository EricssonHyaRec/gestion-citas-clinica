<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mensajes', function (Blueprint $t) {
            $t->boolean('asistido_ia')->default(false); // el mensaje fue interpretado con Gemini
        });
    }

    public function down(): void
    {
        Schema::table('mensajes', function (Blueprint $t) {
            $t->dropColumn('asistido_ia');
        });
    }
};
