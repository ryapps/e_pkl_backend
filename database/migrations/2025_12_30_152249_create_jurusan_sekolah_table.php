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

        // Jika tabel jurusan_sekolah sudah ada, maka lewat migration
        if (Schema::hasTable('jurusan_sekolah')){
            return;
        }

        // Jika tabel jurusan tidak ada, maka munculkan warning 
        if (schema::hasTable('jurusan')){
            logger()->warning('Migration tabel jurusan_sekolah dilewati karena tidak ada tabel jurusan');
        }
        // Jika tabel jurusan tidak ada, maka munculkan warning 
        if (schema::hasTable('sekolah')){
            logger()->warning('Migration tabel jurusan_sekolah dilewati karena tidak ada tabel sekolah');
        }

        Schema::create('jurusan_sekolah', function (Blueprint $table) {
            $table->foreignUuid('id_jurusan')->references('id')->on('jurusan');
            $table->foreignUuid('id_sekolah')->references('id')->on('sekolah');

            $table->primary(['id_jurusan', 'id_sekolah']);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jurusan_sekolah');
    }
};
