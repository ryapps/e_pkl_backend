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

        // Jika tabel admin_cabang sudah ada, maka lewat migration
        if (Schema::hasTable('admin_cabang')){
            return;
        }

        // Jika tabel cabang tidak ada, maka munculkan warning 
        if (schema::hasTable('cabang')){
            logger()->warning('Migration tabel admin_cabang dilewati karena tidak ada tabel cabang');
        }
        // Jika tabel user tidak ada, maka munculkan warning 
        if (schema::hasTable('users')){
            logger()->warning('Migration tabel admin_cabang dilewati karena tidak ada tabel users');
        }

        Schema::create('admin_cabang', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama')->nullable();
            $table->foreignUuid('id_cabang')->nullable()->references('id')->on('cabang');
            $table->foreignUuid('id_user')->nullable()->references('id')->on('users');
            $table->string('nomor_hp')->nullable();
            $table->string('avatar')->nullable();
            $table->string('email')->unique()->nullable();
            $table->string('password')->nullable();
            $table->text('description')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_cabang');
    }
};
