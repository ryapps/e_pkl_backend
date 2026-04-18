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
        Schema::table('jam_kantor', function (Blueprint $table) {
            $table->renameColumn('awal_masuk', 'masuk');
            $table->renameColumn('awal_istirahat', 'istirahat');
            $table->renameColumn('awal_kembali', 'kembali');
            $table->renameColumn('akhir_pulang', 'pulang');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jam_kantor', function (Blueprint $table) {
            //
        });
    }
};
