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
        Schema::create('trabajo_grados', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('autor');
            $table->string('tutor');
            $table->string('modalidad');

            $table->text('resumen');
            $table->text('palabras_clave');

            $table->year('anio');

            $table->string('archivo_pdf');

            $table->string('codigo_fuente')->nullable();

            $table->enum('estado', [
                'Enviado',
                'En revision',
                'Observado',
                'Aprobado Tutor',
                'Aprobado Biblioteca',
                'Archivado'
            ])->default('Enviado');

          
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trabajo_grados');
    }
};
