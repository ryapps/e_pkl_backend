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
        Schema::table('magang', function (Blueprint $table) {
            if (Schema::hasColumn('magang', 'id_perusahaan')) {
                $table->dropForeign(['id_perusahaan']);
                $table->dropColumn(['id_perusahaan']);
            }

            if (Schema::hasColumn('magang', 'id_cabang')) {
                $table->dropForeign(['id_cabang']);
                $table->dropColumn(['id_cabang']);
            }

            if (Schema::hasColumn('magang', 'id_divisi')) {
                $table->dropForeign(['id_divisi']);
                $table->dropColumn(['id_divisi']);
            }

            if (Schema::hasColumn('magang', 'id_mentor')) {
                $table->dropForeign(['id_mentor']);
                $table->dropColumn(['id_mentor']);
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
