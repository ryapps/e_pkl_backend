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

        // Jika tabel kehadiran sudah ada, maka lewat migration
        if (Schema::hasTable('kehadiran')){
            return;
        }

        // Jika tabel peserta tidak ada, maka munculkan warning 
        if (schema::hasTable('peserta')){
            logger()->warning('Migration tabel kehadiran dilewati karena tidak ada tabel peserta');
        }
        // Jika tabel absensi tidak ada, maka munculkan warning 
        if (schema::hasTable('absensi')){
            logger()->warning('Migration tabel kehadiran dilewati karena tidak ada tabel absensi');
        }

        if (!Schema::hasTable('kehadiran')) {
            Schema::create('kehadiran', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->foreignUuid('id_peserta')->nullable()->references('id')->on('peserta');
                $table->foreignUuid('id_absensi')->nullable()->references('id')->on('absensi');
                $table->date('tanggal')->nullable();
                $table->boolean('status_kehadiran')->nullable();   
                $table->enum('metode',['online','rfid'])->nullable();
                $table->time('jam_masuk')->nullable();
                $table->time('jam_pulang')->nullable();
                $table->time('jam_istirahat')->nullable();
                $table->time('jam_kembali')->nullable();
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
        if (Schema::hasTable('kehadiran')) {
            Schema::drop('kehadiran');
        }
    }
};