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
        if (schema::hasTable('jurnal')){
            logger()->warning('migration di lewati karena di DB sudah ada tabel jurnal');
            return;
        }

        // cek dependency menggunakan operator OR
        if (
            !schema::hasTable('peserta') ||
            !schema::hasTable('perusahaan') ||
            !schema::hasTable('cabang')
        ){
            logger()->warning('Migration jurnal dilewati karena dependency belum lengkap ');
            return;
        }
        
        Schema::create('jurnal', function (Blueprint $table) {
            $table->uuid("id")->primary();
            $table->foreignUuid('id_peserta')->nullable()->references('id')->on('peserta');
            $table->foreignUuid('id_perusahaan')->nullable()->references('id')->on("perusahaan");
            $table->foreignUuid('id_cabang')->nullable()->references('id')->on('cabang');
            $table->string('judul', 255)->nullable();
            $table->string('bukti',255)->nullable();
            $table->text('deskripsi')->nullable();
            $table->date('tanggal')->nullable();
            $table->timestamps();
            $table->softDeletes();  
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jurnal');
    }
};
