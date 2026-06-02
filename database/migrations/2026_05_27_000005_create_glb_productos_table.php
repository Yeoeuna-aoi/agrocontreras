<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('GLB_PRODUCTO', function (Blueprint $table) {
            $table->id('PRD_ID');
            $table->unsignedBigInteger('GRP_ID')->comment('FK → GLB_GRUPO');
            $table->unsignedBigInteger('CLS_ID')->comment('FK → GLB_CLASE');
            $table->unsignedBigInteger('FMA_ID')->comment('FK → GLB_FAMILIA');
            $table->unsignedBigInteger('UMD_ID')->comment('FK → GLB_UNIDADMEDIDA');
            $table->string('PRD_CODIGO', 40)->comment('Código del producto');
            $table->string('PRD_DENOMINACION', 120)->comment('Nombre / denominación');
            $table->text('PRD_DESCRIPCION')->nullable()->comment('Descripción extendida');
            $table->tinyInteger('PRD_ESTADO')->default(1)->comment('1: Activo, 2: Inactivo');
            $table->timestamp('PRD_FECHAREG')->useCurrent();

            $table->foreign('GRP_ID')->references('GRP_ID')->on('GLB_GRUPO');
            $table->foreign('CLS_ID')->references('CLS_ID')->on('GLB_CLASE');
            $table->foreign('FMA_ID')->references('FMA_ID')->on('GLB_FAMILIA');
            $table->foreign('UMD_ID')->references('UMD_ID')->on('GLB_UNIDADMEDIDA');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('GLB_PRODUCTO');
    }
};
