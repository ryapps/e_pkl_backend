<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (schema::hasTable('jam_kantor')){
            logger()->warning('migration di lewati karena di DB sudah ada tabel jam_kantor');
            return;
        }
        if (!schema::hasTable('cabang')){
            logger()->warning('migration di lewati karena tidak ada table cabang di DB');
            return;
        }

        Schema::create('jam_kantor', function (Blueprint $table) {
            $table->uuid("id")->primary();
            $table->uuid('id_cabang')->nullable();
            $table->string ('hari', 20)->nullable();
            $table->time('awal_masuk')->nullable();
            $table->time('akhir_masuk')->nullable();
            $table->time('awal_istirahat')->nullable();
            $table->time('akhir_istirahat')->nullable();
            $table->time('awal_kembali')->nullable();
            $table->time('akhir_kembali')->nullable();
            $table->time('awal_pulang')->nullable();
            $table->time('akhir_pulang')->nullable();
            $table->enum('status', ['masuk', 'libur'])->default('masuk')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_cabang')->references('id')->on('cabang');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jam_kantor');
    }
};
