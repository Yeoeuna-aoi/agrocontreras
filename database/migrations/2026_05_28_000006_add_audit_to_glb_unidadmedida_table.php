<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('glb_unidadmedida', function (Blueprint $table) {
            $table->string('USR_CREA', 100)->nullable();
            $table->timestamp('FEC_CREA')->nullable();
            $table->string('USR_MODI', 100)->nullable();
            $table->timestamp('FEC_MODI')->nullable();
            $table->string('USR_BAJA', 100)->nullable();
            $table->timestamp('FEC_BAJA')->nullable();
        });
    }
    public function down(): void {
        Schema::table('glb_unidadmedida', function (Blueprint $table) {
            $table->dropColumn(['USR_CREA','FEC_CREA','USR_MODI','FEC_MODI','USR_BAJA','FEC_BAJA']);
        });
    }
};
