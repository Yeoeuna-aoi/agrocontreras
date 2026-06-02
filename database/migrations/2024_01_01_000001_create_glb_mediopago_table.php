<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('GLB_MEDIOPAGO', function (Blueprint $table) {
            $table->char('MPO_ID', 3)->primary()->comment('Id Principal');
            $table->char('MPO_SUNAT', 3);
            $table->string('MPO_DESCRIPCION', 100);
            $table->integer('MPO_ESTADO')->default(1)->comment('1: Activo, 2: Inactivo');
            $table->timestamp('MPO_FECHAREG')->useCurrent()->comment('Fecha de Registro');
            $table->integer('LOG_ID')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('GLB_MEDIOPAGO');
    }
};
