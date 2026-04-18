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
       if (!Schema::hasTable('cabang')) {

            Schema::create('cabang', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->foreignUuid('id_user')->nullable()->references('id')->on('users');
                $table->foreignUuid('id_perusahaan')->nullable()->references('id')->on('perusahaan');
                $table->string('nama')->nullable();
                $table->string('bidang_usaha')->nullable();
                $table->string('provinsi')->nullable();
                $table->string('kota')->nullable();
                $table->string('alamat')->nullable();
                $table->boolean('is_active')->default(true)->nullable();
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
        if (Schema::hasTable('cabang')) {
            Schema::drop('cabang');
        }
    }
};
