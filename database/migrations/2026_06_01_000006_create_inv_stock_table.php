<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inv_stock', function (Blueprint $table) {
            $table->id('STK_ID');
            $table->unsignedBigInteger('PRD_ID')->unique()->comment('FK producto');
            $table->decimal('STK_CANTIDAD', 12, 4)->default(0);
            $table->decimal('STK_PRECIO_PROM', 12, 4)->default(0)->comment('Precio promedio ponderado');
            $table->decimal('STK_VALOR_TOTAL', 12, 2)->default(0)->comment('Cantidad * PrecioProm');
            $table->timestamp('STK_FECHA_ACT')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('PRD_ID')->references('PRD_ID')->on('glb_producto');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inv_stock');
    }
};
