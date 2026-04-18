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
        // Idempotent migration: skip jika tabel sudah ada

        // Jika tabel surat_penerimaan sudah ada, maka lewat migration
        if (Schema::hasTable('surat_penerimaan')){
            return;
        }

        // Jika tabel peserta tidak ada, maka munculkan warning 
        if (schema::hasTable('peserta')){
            logger()->warning('Migration tabel surat_penerimaan dilewati karena tidak ada tabel peserta');
        }
        // Jika tabel perusahaan tidak ada, maka munculkan warning 
        if (schema::hasTable('perusahaan')){
            logger()->warning('Migration tabel surat_penerimaan dilewati karena tidak ada tabel perusahaan');
        }
        // Jika tabel cabang tidak ada, maka munculkan warning 
        if (schema::hasTable('cabang')){
            logger()->warning('Migration tabel surat_penerimaan dilewati karena tidak ada tabel cabang');
        }

        Schema::create('surat_penerimaan', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('id_peserta')->nullable()->references('id')->on('peserta');
            $table->foreignUuid('id_perusahaan')->nullable()->references('id')->on('perusahaan');
            $table->foreignUuid('id_cabang')->nullable()->references('id')->on('cabang');
            $table->string('nama')->nullable();
            $table->string('jurusan')->nullable();
            $table->enum('pendidikan', ['SMK', 'kuliah'])->nullable();
            $table->string('nomer_surat')->nullable();
            $table->date('selesai_magang')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_penerimaan');
    }
};
