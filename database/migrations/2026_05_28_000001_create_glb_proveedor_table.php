<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('glb_proveedor', function (Blueprint $table) {
            $table->increments('PRV_ID');
            $table->string('PRV_RUC', 20)->nullable();
            $table->string('PRV_RAZON_SOCIAL', 200);
            $table->string('PRV_NOMBRE_COMERCIAL', 200)->nullable();
            $table->string('PRV_DIRECCION', 300)->nullable();
            $table->string('PRV_TELEFONO', 20)->nullable();
            $table->string('PRV_EMAIL', 100)->nullable();
            $table->string('PRV_CONTACTO', 100)->nullable();
            $table->tinyInteger('PRV_ESTADO')->default(1)->comment('1:Activo 2:Inactivo');
            $table->timestamp('PRV_FECHAREG')->useCurrent();
            $table->string('USR_CREA', 100)->nullable();
            $table->timestamp('FEC_CREA')->nullable();
            $table->string('USR_MODI', 100)->nullable();
            $table->timestamp('FEC_MODI')->nullable();
            $table->string('USR_BAJA', 100)->nullable();
            $table->timestamp('FEC_BAJA')->nullable();
        });
    }
    public function down(): void { Schema::dropIfExists('glb_proveedor'); }
};
