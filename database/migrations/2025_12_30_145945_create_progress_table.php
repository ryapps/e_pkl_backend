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

        // Jika tabel progress sudah ada, maka lewat migration
        if (Schema::hasTable('progress')){
            return;
        }

        // Jika tabel peserta tidak ada, maka munculkan warning 
        if (schema::hasTable('peserta')){
            logger()->warning('Migration progress dilewati karena tidak ada tabel peserta');
        }
        
        Schema::create('progress', function (Blueprint $table) {
            $table->uuid('id');
            $table->foreignUuid('id_peserta')->nullable()->references('id')->on('peserta');
            $table->string('deskripsi')->nullable();
            $table->boolean('status')->default(false)->nullable(); // false = belum selesai

            $table->timestamps();
            $table->softDeletes();
           
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('progress');
    }
};
