<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDivisiKategoriTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('divisi_kategori')) {
            Schema::create('divisi_kategori', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->foreignUuid('id_divisi')->nullable()->references('id')->on('divisi');
                $table->foreignUuid('id_kategori')->nullable()->references('id')->on('kategori_proyek');
                $table->unsignedInteger('urutan')->default(1)->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('divisi_kategori')) {
            Schema::drop('divisi_kategori');
        }
    }
}
