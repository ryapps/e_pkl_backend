<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDivisiTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('divisi')) {
            Schema::create('divisi', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->foreignUuid('id_cabang')->nullable()->references('id')->on('cabang');
                $table->string('nama', 50)->nullable(false);
                $table->text('catatan')->nullable();
                $table->text('ketentuan_divisi')->nullable();
                $table->date('tgl')->nullable();
                $table->string('foto_cover')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('divisi')) {
            Schema::drop('divisi');
        }
    }
}
