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
        if (!Schema::hasTable('piket_peserta')) {
            Schema::create('piket_peserta', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->foreignUuid('id_peserta')->nullable()->references('id')->on('peserta');
                $table->foreignUuid('id_piket')->nullable()->references('id')->on('piket');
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
        if (Schema::hasTable('piket_peserta')) {
            Schema::drop('piket_peserta');
        }
    }
};