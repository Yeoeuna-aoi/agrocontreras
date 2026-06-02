<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('glb_ingrediente', function (Blueprint $table) {
            $table->increments('ING_ID');
            $table->string('ING_NOMBRE', 200);
            $table->text('ING_DESCRIPCION')->nullable();
            $table->tinyInteger('ING_ESTADO')->default(1)->comment('1:Activo 2:Inactivo');
            $table->timestamp('ING_FECHAREG')->useCurrent();
            $table->string('USR_CREA', 100)->nullable();
            $table->timestamp('FEC_CREA')->nullable();
            $table->string('USR_MODI', 100)->nullable();
            $table->timestamp('FEC_MODI')->nullable();
            $table->string('USR_BAJA', 100)->nullable();
            $table->timestamp('FEC_BAJA')->nullable();
        });
    }
    public function down(): void { Schema::dropIfExists('glb_ingrediente'); }
};
