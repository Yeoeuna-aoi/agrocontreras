<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('GLB_UNIDADMEDIDA', function (Blueprint $table) {
            $table->id('UMD_ID');
            $table->string('UMD_NOMBRE', 40);
            $table->tinyInteger('UMD_ESTADO')->default(1)->comment('1: Activo, 2: Inactivo');
            $table->timestamp('UMD_FECHAREG')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('GLB_UNIDADMEDIDA');
    }
};
