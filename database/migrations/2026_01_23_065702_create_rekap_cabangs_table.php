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
        if (!Schema::hasTable('rekap_cabangs')) {

            Schema::create('rekap_cabangs', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->foreignUuid('id_cabang')->nullable()->references('id')->on('cabang');
                $table->integer('total_peserta')->nullable();
                $table->integer('total_admin')->nullable();
                $table->integer('total_mentor')->nullable();
                $table->integer('total_divisi')->nullable();
                $table->json('peserta_per_bulan')->nullable();
                $table->json('peserta_per_divisi')->nullable();
                $table->json('mentor_per_divisi')->nullable();
                $table->json('absensi_12_bulan')->nullable();
                $table->json('rekap_jurnal_peserta')->nullable();
                $table->json('pendaftar_per_bulan')->nullable();
                $table->softDeletes();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         if (Schema::hasTable('rekap_cabangs')) {
            Schema::drop('rekap_cabangs');
        }
    }
};
