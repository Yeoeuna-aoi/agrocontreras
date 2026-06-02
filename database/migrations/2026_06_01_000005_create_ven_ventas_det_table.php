<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ven_ventas_det', function (Blueprint $table) {
            $table->id('DET_ID');
            $table->unsignedBigInteger('VEN_ID');
            $table->unsignedBigInteger('PRD_ID')->comment('FK producto');
            $table->decimal('DET_CANTIDAD', 12, 4);
            $table->decimal('DET_PRECIO_UNIT', 12, 4)->comment('Precio unitario sin IGV');
            $table->decimal('DET_IGV', 12, 2)->default(0);
            $table->decimal('DET_SUBTOTAL', 12, 2);
            $table->decimal('DET_TOTAL', 12, 2);

            $table->foreign('VEN_ID')->references('VEN_ID')->on('ven_ventas')->onDelete('cascade');
            $table->foreign('PRD_ID')->references('PRD_ID')->on('glb_producto');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ven_ventas_det');
    }
};
