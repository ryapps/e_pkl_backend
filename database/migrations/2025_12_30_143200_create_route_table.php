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

        // Jika tabel route sudah ada, maka lewat migration
        if (Schema::hasTable('route')){
            return;
        }

        // Jika tabel peserta tidak ada, maka munculkan warning 
        if (schema::hasTable('peserta')){
            logger()->warning('Migration tabel route dilewati karena tidak ada tabel peserta');
        }
        // Jika tabel kategori_proyek tidak ada, maka munculkan warning 
        if (schema::hasTable('kategori_proyek')){
            logger()->warning('Migration tabel route dilewati karena tidak ada tabel kategori_proyek');
        }

        Schema::create('route', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('id_peserta')->nullable()->references('id')->on('peserta');
            $table->foreignUuid('id_kategori_proyek')->nullable()->references('id')->on('kategori_proyek');
            $table->date('mulai')->nullable();
            $table->date('selesai')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('route');
    }
};
