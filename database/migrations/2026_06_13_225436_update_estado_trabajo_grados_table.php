<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE trabajo_grados MODIFY COLUMN estado VARCHAR(50) NOT NULL DEFAULT 'Enviado'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE trabajo_grados MODIFY COLUMN estado ENUM('Enviado','En Revisión','Observado','Aprobado','Archivado') NOT NULL DEFAULT 'Enviado'");
    }
};