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
        if (Schema::hasTable('jadwal_presentasi')){
            return;
        }

        Schema::create('jadwal_presentasi', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('id_mentor')->nullable()->references('id')->on('mentor');
            $table->integer('kuota')->nullable();
            $table->string('link_zoom')->nullable();
            $table->string('lokasi')->nullable();
            $table->date('tanggal')->nullable();
            $table->time('waktu_mulai')->nullable();
            $table->time('waktu_selesai')->nullable();
            $table->enum('tipe',['offline', 'online'])->nullable(); 
            $table->enum('status',['dijadwalkan','selesai'])->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_presentasi');
    }
};
