<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inv_movimientos', function (Blueprint $table) {
            $table->id('MOV_ID');
            $table->unsignedBigInteger('PRD_ID');
            $table->string('MOV_TIPO', 1)->comment('E=Entrada, S=Salida, A=Ajuste');
            $table->string('MOV_ORIGEN', 20)->nullable()->comment('COMPRA, VENTA, AJUSTE');
            $table->unsignedBigInteger('MOV_REF_ID')->nullable()->comment('ID del documento de origen');
            $table->decimal('MOV_CANTIDAD', 12, 4);
            $table->decimal('MOV_PRECIO_UNIT', 12, 4)->default(0);
            $table->decimal('MOV_SALDO_CANT', 12, 4)->comment('Saldo acumulado tras movimiento');
            $table->decimal('MOV_SALDO_VALOR', 12, 2)->comment('Valor acumulado tras movimiento');
            $table->text('MOV_GLOSA')->nullable();
            $table->timestamp('MOV_FECHA')->useCurrent();
            $table->integer('LOG_ID')->default(0);

            $table->foreign('PRD_ID')->references('PRD_ID')->on('glb_producto');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inv_movimientos');
    }
};
