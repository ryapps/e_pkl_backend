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

        // Jika tabel revisi sudah ada, maka lewat migration
        if (Schema::hasTable('revisi')){
            return;
        }

        // Jika tabel peserta tidak ada, maka munculkan warning 
        if (schema::hasTable('peserta')){
            logger()->warning('Migration tabel revisi dilewati karena tidak ada tabel peserta');
        }
        // Jika tabel route tidak ada, maka munculkan warning 
        if (schema::hasTable('route')){
            logger()->warning('Migration tabel revisi dilewati karena tidak ada tabel route');
        }
        // Jika tabel mentor tidak ada, maka munculkan warning 
        if (schema::hasTable('mentor')){
            logger()->warning('Migration tabel revisi dilewati karena tidak ada tabel mentor');
        }

        Schema::create('revisi', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('id_peserta')->nullable()->references('id')->on('peserta');
            $table->foreignUuid('id_route')->nullable()->references('id')->on('route');
            $table->string('tahap_revisi')->nullable();
            $table->integer('no_urut')->nullable();
            $table->text('revisi_text')->nullable();
            $table->boolean('is_checked')->default(false);
            $table->foreignUuid('checked_by')->nullable()->references('id')->on('mentor');
            $table->timestamp('checked_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('revisi');
    }
};