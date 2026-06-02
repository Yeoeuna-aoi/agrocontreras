<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('GLB_FAMILIA', function (Blueprint $table) {
            $table->id('FMA_ID');
            $table->unsignedBigInteger('CLS_ID')->comment('FK → GLB_CLASE');
            $table->string('FMA_NOMBRE', 80);
            $table->tinyInteger('FMA_ESTADO')->default(1)->comment('1: Activo, 2: Inactivo');
            $table->timestamp('FMA_FECHAREG')->useCurrent();

            $table->foreign('CLS_ID')->references('CLS_ID')->on('GLB_CLASE')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('GLB_FAMILIA');
    }
};
