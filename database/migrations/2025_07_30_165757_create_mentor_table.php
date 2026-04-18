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

        // Jika tabel mentor sudah ada, maka lewat migration
        if (Schema::hasTable('mentor')){
            return;
        }

        // Jika tabel divisi tidak ada, maka munculkan warning 
        if (schema::hasTable('divisi')){
            logger()->warning('Migration tabel mentor dilewati karena tidak ada tabel divisi');
        }
        // Jika tabel cabang tidak ada, maka munculkan warning 
        if (schema::hasTable('cabang')){
            logger()->warning('Migration tabel mentor dilewati karena tidak ada tabel cabang');
        }
        // Jika tabel user tidak ada, maka munculkan warning 
        if (schema::hasTable('users')){
            logger()->warning('Migration tabel mentor dilewati karena tidak ada tabel users');
        }

        Schema::create('mentor', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('id_user')->nullable()->references('id')->on('users');
            $table->foreignUuid('id_divisi')->nullable()->references('id')->on('divisi');
            $table->foreignUuid('id_cabang')->nullable()->references('id')->on('cabang');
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
        Schema::dropIfExists('mentor');
    }
};


