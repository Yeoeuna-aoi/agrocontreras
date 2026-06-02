<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('GLB_CLASE', function (Blueprint $table) {
            $table->id('CLS_ID');
            $table->unsignedBigInteger('GRP_ID')->comment('FK → GLB_GRUPO');
            $table->string('CLS_NOMBRE', 80);
            $table->tinyInteger('CLS_ESTADO')->default(1)->comment('1: Activo, 2: Inactivo');
            $table->timestamp('CLS_FECHAREG')->useCurrent();

            $table->foreign('GRP_ID')->references('GRP_ID')->on('GLB_GRUPO')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('GLB_CLASE');
    }
};
