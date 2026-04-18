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
        if (Schema::hasTable('rekap_perusahaan')){
            return;
        }

        Schema::create('rekap_perusahaan', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('id_perusahaan')->nullable()->references('id')->on('perusahaan');
            $table->tinyInteger('total_cabang')->default(0)->nullable();
            $table->tinyInteger('total_jurnal')->default(0)->nullable();
            $table->json('peserta')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekap_perusahaan');
    }
};
