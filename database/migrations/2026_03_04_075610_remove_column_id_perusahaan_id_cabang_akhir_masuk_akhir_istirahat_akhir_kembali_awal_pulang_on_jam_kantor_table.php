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
            if (Schema::hasColumn('jam_kantor', 'id_perusahaan')) {
                $table->dropForeign(['id_perusahaan']);
                $table->dropColumn(['id_perusahaan']);
            }
             if (Schema::hasColumn('jam_kantor', 'id_cabang')) {
                $table->dropForeign(['id_cabang']);
                $table->dropColumn(['id_cabang']);
            }
            if (Schema::hasColumn('jam_kantor', 'akhir_masuk')) {
                $table->dropColumn(['akhir_masuk']);
            }
            if (Schema::hasColumn('jam_kantor', 'akhir_istirahat')) {
                $table->dropColumn(['akhir_istirahat']);
            }
            if (Schema::hasColumn('jam_kantor', 'akhir_kembali')) {
                $table->dropColumn(['akhir_kembali']);
            }
            if (Schema::hasColumn('jam_kantor', 'awal_pulang')) {
                $table->dropColumn(['awal_pulang']);
            }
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
