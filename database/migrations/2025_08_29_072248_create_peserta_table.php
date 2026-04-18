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
        if (schema::hasTable('peserta')){
            logger()->warning('migration di lewati karena di DB sudah ada table peserta');
            return;
        }
        // cek dependency menggunakan operator OR
        if (
            !schema::hasTable('perusahaan') ||
            !schema::hasTable('users') ||
            !schema::hasTable('divisi') ||
            !schema::hasTable('cabang') ||
            !schema::hasTable('mentor')
        ){
            logger()->warning('Migration peserta dilewati karena dependency belum lengkap ');
            return;
        }

        Schema::create('peserta', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('id_perusahaan')->nullable()->references('id')->on('perusahaan');
            $table->foreignUuid('id_user')->nullable()->references('id')->on('users');
            $table->foreignUuid('id_divisi')->nullable()->references('id')->on('divisi');
            $table->foreignUuid('id_cabang')->nullable()->references('id')->on('cabang');
            $table->foreignUuid('id_mentor')->nullable()->references('id')->on('mentor');
            $table->string('nama', 255)->nullable();
            $table->string('nisn', 255)->nullable();
            $table->string('jurusan', 255)->nullable();
            $table->string('sekolah', 255)->nullable();
            $table->string('nomor_identitas', 255)->nullable();
            $table->string('tempat_lahir', 255)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->string('alamat', 255)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peserta');
    }
};
