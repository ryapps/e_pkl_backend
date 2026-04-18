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
       if (!Schema::hasTable('lowongan')) {

            Schema::create('lowongan', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->foreignUuid('id_perusahaan')->nullable()->references('id')->on('perusahaan');
                $table->foreignUuid('id_cabang')->nullable()->references('id')->on('cabang');
                $table->foreignUuid('id_divisi')->nullable()->references('id')->on('divisi');
                $table->integer('max_kuota')->nullable();
                $table->date('tanggal_mulai')->nullable();
                $table->date('tanggal_selesai')->nullable();
                $table->text('requirement')->nullable();
                $table->text('jobdesc')->nullable();
                $table->boolean('status')->default(true)->nullable();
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
       if (Schema::hasTable('lowongan')) {
            Schema::drop('lowongan');
        }
    }
};
