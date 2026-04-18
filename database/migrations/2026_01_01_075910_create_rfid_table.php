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

        // jika tabel rfid sudah ada, maka lewat migration
        if (Schema::hasTable('rfid')){
            return;
        }

        // jika tabel peserta tidak ada, maka munculkan warning
        if (!schema::hasTable('peserta')){
            logger()->warning('Migration tabel rfid dilewati karena Tidak ada table peserta');
            return;
        }
        
        Schema::create('rfid', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('id_peserta')->nullable()->references('id')->on('peserta');
            $table->string('rfid_code', 255)->nullable()->unique();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rfid');
    }
};
