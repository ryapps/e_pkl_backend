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
        
       if (!Schema::hasTable('izin')) {

            Schema::create('izin', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->foreignUuid('id_peserta')->nullable()->references('id')->on('peserta');
                $table->foreignUuid('id_cabang')->nullable()->references('id')->on('cabang');
                $table->enum('jenis', ['izin', 'sakit'])->nullable();
                $table->enum('status_izin', ['diterima', 'ditolak', 'menunggu'])->nullable();
                $table->string('deskripsi')->nullable();
                $table->date('mulai')->nullable();
                $table->date('selesai')->nullable();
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
       if (Schema::hasTable('izin')) {
            Schema::drop('izin');
        }
    }
};
