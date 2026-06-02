<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('GLB_ESTADOCIVIL', function (Blueprint $table) {
            $table->increments('ETC_ID')->comment('Id');
            $table->string('ETC_DESCRIPCION', 50);
            $table->integer('ETC_ESTADO')->default(1)->comment('1: Activo, 2: Inactivo');
            $table->timestamp('ETC_FECHAREG')->useCurrent()->comment('Fecha y Hora de registro');
            $table->integer('LOG_ID')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('GLB_ESTADOCIVIL');
    }
};
