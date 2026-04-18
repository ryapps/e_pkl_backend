<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /**
         * JIKA TABEL BELUM ADA → CREATE
         */
        if (!Schema::hasTable('rekap_kehadiran')) {
            Schema::create('rekap_kehadiran', function (Blueprint $table) {

                $table->uuid('id')->primary();

                $table->foreignUuid('id_peserta')
                    ->nullable()
                    ->references('id')
                    ->on('peserta');

                $table->tinyInteger('total_terlambat')->nullable();
                $table->tinyInteger('total_hadir')->nullable();
                $table->tinyInteger('total_izin')->nullable();
                $table->tinyInteger('total_alpha')->nullable();

                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        /**
         * JIKA TABEL ADA → DROP
         */
        if (Schema::hasTable('rekap_kehadiran')) {
            Schema::drop('rekap_kehadiran');
        }
    }
};
