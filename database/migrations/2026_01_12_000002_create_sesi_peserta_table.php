<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sesi_peserta', function (Blueprint $table) {
            $table->uuid('sesi_id')->index();
            $table->uuid('peserta_id')->index();
            $table->uuid('magang_id')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->primary(['sesi_id', 'peserta_id']);
            $table->foreign('sesi_id')->references('id')->on('sesi')->onDelete('cascade');
            $table->foreign('peserta_id')->references('id')->on('peserta')->onDelete('cascade');
            $table->foreign('magang_id')->references('id')->on('magang')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sesi_peserta');
    }
};
