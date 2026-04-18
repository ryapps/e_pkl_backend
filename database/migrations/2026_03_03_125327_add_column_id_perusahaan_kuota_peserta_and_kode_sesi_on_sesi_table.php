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
        Schema::table('sesi', function (Blueprint $table) {
            if (!Schema::hasColumn('sesi', 'id_perusahaan')) {
                $table->uuid('id_perusahaan')->nullable()->after('id');
                $table->foreign('id_perusahaan')->references('id')->on('perusahaan');
            }
            if (!Schema::hasColumn('sesi', 'kuota_peserta')) {
                $table->integer('kuota_peserta')->after('foto')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
