<?php

use App\Models\Project;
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
        if (schema::hasTable('project')){
            return;
        }

        // cek dependency menggunakan operator OR
        if (
            !schema::hasTable('peserta') ||
            !schema::hasTable('cabang') ||
            !schema::hasTable('kategori_proyek')
        ){
            logger()->warning('Migration jurnal dilewati karena dependency belum lengkap ');
            return;
        }
    
        Schema::create('project', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('id_peserta')->nullable()->references('id')->on('peserta');
            $table->foreignUuid('id_cabang')->nullable()->references('id')->on('cabang');
            $table->foreignUuid('id_kategori_proyek')->nullable()->references('id')->on('kategori_proyek');
            $table->string('nama', 100)->nullable();
            $table->enum('status', ['pending', 'complete'])->nullable();
            $table->string('deskripsi', 255)->nullable();
            $table->date('mulai')->nullable();
            $table->date('selesai')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project');
    }
};
