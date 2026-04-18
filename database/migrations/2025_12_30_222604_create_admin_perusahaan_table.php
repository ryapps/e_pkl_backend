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
        if (Schema::hasTable('admin_perusahaan')){
            return;
        }

        Schema::create('admin_perusahaan', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->foreignUuid('id_perusahaan')->nullable()->references('id')->on('perusahaan');
                $table->foreignUuid('id_divisi')->nullable()->references('id')->on('divisi');
                $table->foreignUuid('id_user')->nullable()->references('id')->on('users');
                $table->string('deskripsi')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_perusahaan');
    }
};
