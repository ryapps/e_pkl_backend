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
        // Add columns to absensi table
        if (Schema::hasTable('absensi')) {
            Schema::table('absensi', function (Blueprint $table) {
                if (!Schema::hasColumn('absensi', 'id_sesi')) {
                    $table->uuid('id_sesi')->nullable()->after('id_peserta');
                    $table->foreign('id_sesi')->references('id')->on('sesi')->onDelete('set null');
                }

                if (!Schema::hasColumn('absensi', 'id_jam_kantor')) {
                    $table->uuid('id_jam_kantor')->nullable()->after('id_sesi');
                    $table->foreign('id_jam_kantor')->references('id')->on('jam_kantor')->onDelete('set null');
                }

                if (!Schema::hasColumn('absensi', 'jam_masuk_real')) {
                    $table->time('jam_masuk_real')->nullable()->after('status');
                }

                if (!Schema::hasColumn('absensi', 'jam_pulang_real')) {
                    $table->time('jam_pulang_real')->nullable()->after('jam_masuk_real');
                }

                if (!Schema::hasColumn('absensi', 'tipe_absensi')) {
                    $table->enum('tipe_absensi', ['masuk', 'pulang', 'istirahat', 'kembali'])->nullable()->after('jam_pulang_real');
                }
            });
        }

        // Add columns to kehadiran table
        if (Schema::hasTable('kehadiran')) {
            Schema::table('kehadiran', function (Blueprint $table) {
                if (!Schema::hasColumn('kehadiran', 'id_sesi')) {
                    $table->uuid('id_sesi')->nullable()->after('id_peserta');
                    $table->foreign('id_sesi')->references('id')->on('sesi')->onDelete('set null');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('absensi')) {
            Schema::table('absensi', function (Blueprint $table) {
                $table->dropForeignKeyIfExists(['id_sesi_foreign']);
                $table->dropForeignKeyIfExists(['id_jam_kantor_foreign']);
                $table->dropColumnIfExists('id_sesi');
                $table->dropColumnIfExists('id_jam_kantor');
                $table->dropColumnIfExists('jam_masuk_real');
                $table->dropColumnIfExists('jam_pulang_real');
                $table->dropColumnIfExists('tipe_absensi');
            });
        }

        if (Schema::hasTable('kehadiran')) {
            Schema::table('kehadiran', function (Blueprint $table) {
                $table->dropForeignKeyIfExists(['id_sesi_foreign']);
                $table->dropColumnIfExists('id_sesi');
            });
        }
    }
};
