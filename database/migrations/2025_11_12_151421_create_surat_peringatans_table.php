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
        if (!Schema::hasTable('surat_peringatan')) {

            Schema::create('surat_peringatan', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->foreignUuid('id_peserta')->nullable()->references('id')->on('peserta');
                $table->foreignUuid('id_cabang')->nullable()->references('id')->on('cabang');
                $table->foreignUuid('id_perusahaan')->nullable()->references('id')->on('perusahaan');
                $table->string('nomor_surat')->nullable();
                $table->string('keterangan_sp')->nullable();
                $table->string('isi_sp')->nullable();
                $table->enum('status_sp', ['SP1', 'SP2', 'SP3'])->default('SP1')->nullable();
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
        if (Schema::hasTable('surat_peringatan')) {
            Schema::drop('surat_peringatan');
        }
    }
};
