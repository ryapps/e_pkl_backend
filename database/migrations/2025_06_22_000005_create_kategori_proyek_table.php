<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKategoriProyekTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('kategori_proyek')) {
            Schema::create('kategori_proyek', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('nama', 50)->nullable(false)->unique();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('kategori_proyek')) {
            Schema::drop('kategori_proyek');
        }
    }
}
