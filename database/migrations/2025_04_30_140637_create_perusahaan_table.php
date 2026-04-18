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
        if (Schema::hasTable('perusahaan')){
            return;
        }

         Schema::create('perusahaan', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('id_user')->nullable()->references('id')->on('users');
            $table->string('nama')->nullable();
            $table->string('telepon')->nullable();
            $table->string('cover')->nullable();
            $table->string('nama_penanggung_jawab')->nullable();
            $table->string('nomor_penanggung_jawab')->nullable();
            $table->string('jabatan_penanggung_jawab')->nullable();
            $table->string('email_penanggung_jawab')->nullable();
            $table->date('tanggal_berdiri')->nullable();
            $table->text('deskripsi')->nullable();
            $table->text('alamat')->nullable();
            $table->string('provinsi')->nullable();
            $table->string('kota')->nullable();
            $table->string('kecamatan')->nullable();
            $table->string('kode_pos')->nullable();
            $table->string('website')->nullable();
            $table->string('legalitas_perusahaan')->nullable();
            $table->string('npwp_perusahaan')->nullable();
            $table->string('profil_background')->nullable();
            $table->boolean('is_premium')->default(false)->nullable();
            $table->boolean('is_active')->default(true)->nullable();
            $table->integer('cabang_limit')->default(1)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perusahaan');
    }
};
