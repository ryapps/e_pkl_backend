<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('prestasi')) {

            Schema::create('prestasi', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->foreignUuid('id_peserta')->nullable()->references('id')->on('peserta');
                $table->string('juara')->nullable();
                $table->string('nama_lomba')->nullable();
                $table->string('kategori')->nullable();
                $table->text('deskripsi')->nullable();
                $table->date('tanggal_lomba')->nullable();
                $table->string('penyelenggara')->nullable();
                $table->enum('tingkat',['sekolah', 'kota', 'provinsi', 'nasional', 'internasional'])->default('sekolah')->nullable();
                $table->string('sertifikat')->nullable();
                $table->softDeletes();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('prestasi')) {
            Schema::drop('prestasi');
        }

    }
};
