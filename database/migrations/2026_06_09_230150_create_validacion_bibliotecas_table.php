<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('validacion_bibliotecas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trabajo_grado_id')
                  ->constrained('trabajo_grados')
                  ->onDelete('cascade');
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');
            $table->date('fecha_validacion');
            $table->enum('estado_validacion', [
                'Pendiente',
                'Aprobado',
                'Rechazado'
            ])->default('Pendiente');
            $table->text('observacion')->nullable();
            $table->string('codigo_registro')->nullable()->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('validacion_bibliotecas');
    }
};