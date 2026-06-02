<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('glb_clientes', function (Blueprint $table) {
            $table->id('CLI_ID');
            $table->string('CLI_TIPODOC', 1)->default('1')->comment('1=DNI, 6=RUC');
            $table->string('CLI_NRODOC', 20)->unique();
            $table->string('CLI_NOMBRES', 100);
            $table->string('CLI_APELLIDOS', 100)->nullable();
            $table->string('CLI_RAZONSOCIAL', 200)->nullable();
            $table->string('CLI_TELEFONO', 20)->nullable();
            $table->string('CLI_EMAIL', 100)->nullable();
            $table->string('CLI_DIRECCION', 250)->nullable();
            $table->string('CLI_UBIGEO', 6)->nullable();
            $table->foreignId('ETC_ID')->nullable()->comment('Estado civil');
            $table->integer('CLI_ESTADO')->default(1)->comment('1=Activo, 2=Inactivo');
            $table->timestamp('CLI_FECHAREG')->useCurrent();
            $table->integer('LOG_ID')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('glb_clientes');
    }
};
