<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trabajo_grados', function (Blueprint $table) {
            $table->string('archivo_codigo')
                  ->nullable()
                  ->after('archivo_pdf');
        });
    }

    public function down(): void
    {
        Schema::table('trabajo_grados', function (Blueprint $table) {
            $table->dropColumn('archivo_codigo');
        });
    }
};