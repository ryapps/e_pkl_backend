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
        if (Schema::hasTable('piket')){
            return;
        }

        Schema::create('piket', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('id_cabang')->nullable()->references('id')->on('cabang')->nullable();
            $table->foreignUuid('id_perusahaan')->nullable()->references('id')->on('perusahaan')->nullable();
            $table->enum('shift', ['pagi', 'sore'])->nullable();
            $table->enum('hari', ['senin', 'selasa', 'rabu', 'kamis', 'jumat',])->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('piket');
    }
};