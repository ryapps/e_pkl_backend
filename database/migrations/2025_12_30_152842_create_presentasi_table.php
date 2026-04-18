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
        if (Schema::hasTable('presentasi')){
            return; 
        }

        Schema::create('presentasi', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('id_peserta')->nullable()->references('id')->on('peserta');
            $table->foreignUuid('id_jadwal_presentasi')->nullable()->references('id')->on('jadwal_presentasi');
            $table->boolean('status')->nullable();
            $table->string('projek')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presentasi');
    }
};