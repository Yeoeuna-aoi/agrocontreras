<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('com_compras', function (Blueprint $table) {
            $table->id('CMP_ID');
            $table->unsignedInteger('PRV_ID')->comment('FK proveedor');
            $table->string('CMP_SERIE', 20)->nullable();
            $table->string('CMP_NUMERO', 20)->nullable();
            $table->string('CMP_TIPODOC', 2)->default('01')->comment('01=Factura, 03=Boleta');
            $table->date('CMP_FECHA');
            $table->string('CMP_MONEDA', 3)->default('PEN');
            $table->decimal('CMP_SUBTOTAL', 12, 2)->default(0);
            $table->decimal('CMP_IGV', 12, 2)->default(0);
            $table->decimal('CMP_TOTAL', 12, 2)->default(0);
            $table->string('CMP_FORMAPAGO', 10)->default('Contado')->comment('Contado, Credito');
            $table->string('CMP_ESTADO', 1)->default('B')->comment('B=Borrador, C=Confirmado, A=Anulado');
            $table->text('CMP_OBSERVACION')->nullable();
            $table->timestamp('CMP_FECHAREG')->useCurrent();
            $table->integer('LOG_ID')->default(0);

            $table->foreign('PRV_ID')->references('PRV_ID')->on('glb_proveedor');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('com_compras');
    }
};
