<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ven_ventas', function (Blueprint $table) {
            $table->id('VEN_ID');
            $table->string('VEN_SERIE', 20)->nullable();
            $table->string('VEN_NUMERO', 20)->nullable();
            $table->string('VEN_TIPODOC', 2)->default('03')->comment('01=Factura, 03=Boleta');
            $table->date('VEN_FECHA');
            $table->unsignedBigInteger('CLI_ID')->comment('FK cliente');
            $table->string('VEN_MONEDA', 3)->default('PEN');
            $table->decimal('VEN_SUBTOTAL', 12, 2)->default(0);
            $table->decimal('VEN_IGV', 12, 2)->default(0);
            $table->decimal('VEN_TOTAL', 12, 2)->default(0);
            $table->string('VEN_FORMAPAGO', 10)->default('Contado')->comment('Contado, Credito');
            $table->string('VEN_ESTADO', 1)->default('B')->comment('B=Borrador, C=Confirmado, A=Anulado');
            $table->text('VEN_OBSERVACION')->nullable();
            $table->timestamp('VEN_FECHAREG')->useCurrent();
            $table->integer('LOG_ID')->default(0);

            $table->foreign('CLI_ID')->references('CLI_ID')->on('glb_clientes');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ven_ventas');
    }
};
