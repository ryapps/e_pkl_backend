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
        if (!Schema::hasTable('magang')) {

            Schema::create('magang', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->foreignUuid('id_peserta')->nullable()->references('id')->on('peserta');
                $table->foreignUuid('id_lowongan')->nullable()->references('id')->on('lowongan');
                $table->foreignUuid('id_mentor')->nullable()->references('id')->on('mentor');
                $table->foreignUuid('id_divisi')->nullable()->references('id')->on('divisi');
                $table->foreignUuid('id_perusahaan')->nullable()->references('id')->on('perusahaan');
                $table->enum('status', ['menunggu', 'diterima', 'ditolak'])->default('menunggu')->nullable();
                $table->date('mulai')->nullable();
                $table->date('selesai')->nullable();
                $table->enum('status_magang', ['online', 'offline'])->nullable();
                $table->unique(['id_peserta', 'id_lowongan']);
                $table->index(['id_peserta', 'id_lowongan']);
                $table->index(['id_lowongan', 'status']);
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
       if (Schema::hasTable('magang')) {
            Schema::drop('magang');
        }
    }
};
