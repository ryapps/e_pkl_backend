<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
            
        Schema::create('sesi', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('id_cabang')->index();
            $table->string('nama');
            $table->string('foto')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_cabang')->references('id')->on('cabang')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sesi');
    }
};
