<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('divisi') && !Schema::hasColumn('divisi', 'id_perusahaan')) {
            Schema::table('divisi', function (Blueprint $table) {
                $table->foreignUuid('id_perusahaan')->nullable()->after('id')->references('id')->on('perusahaan');
            });
        }
    }

    public function down()
    {
       //
    }
};
