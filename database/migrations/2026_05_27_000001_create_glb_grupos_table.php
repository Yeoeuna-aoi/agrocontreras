<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('GLB_GRUPO', function (Blueprint $table) {
            $table->id('GRP_ID');
            $table->string('GRP_CODIGO', 10)->unique();
            $table->string('GRP_NOMBRE', 80);
            $table->tinyInteger('GRP_ESTADO')->default(1)->comment('1: Activo, 2: Inactivo');
            $table->timestamp('GRP_FECHAREG')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('GLB_GRUPO');
    }
};
