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
        // Update absensi table to support alpha
        if (Schema::hasTable('absensi')) {
            Schema::table('absensi', function (Blueprint $table) {
                // Update tipe_absensi enum to include 'alpha'
                if (Schema::hasColumn('absensi', 'tipe_absensi')) {
                    $table->enum('tipe_absensi', ['masuk', 'pulang', 'istirahat', 'kembali', 'alpha'])
                        ->change(); // Change existing column
                }

                // Add status_masuk if not exists
                if (!Schema::hasColumn('absensi', 'status_masuk')) {
                    $table->enum('status_masuk', ['hadir', 'terlambat', 'alpha'])->nullable()->after('tipe_absensi');
                }

                // Add status_kembali if not exists
                if (!Schema::hasColumn('absensi', 'status_kembali')) {
                    $table->enum('status_kembali', ['hadir', 'terlambat'])->nullable()->after('status_masuk');
                }

                if (!Schema::hasColumn('absensi', 'jam_istirahat_real')) {
                    $table->time('jam_istirahat_real')->nullable()->after('jam_masuk_real');
                }

                if (!Schema::hasColumn('absensi', 'jam_kembali_real')) {
                    $table->time('jam_kembali_real')->nullable()->after('jam_istirahat_real');
                }
            });
        }

        // Update kehadiran table to support alpha via metode='system'
        if (Schema::hasTable('kehadiran')) {
            Schema::table('kehadiran', function (Blueprint $table) {
                // Update metode enum to include 'system' (for auto-generated records)
                if (Schema::hasColumn('kehadiran', 'metode')) {
                    $table->enum('metode', ['online', 'rfid', 'system'])->change();
                }

                // Change status_kehadiran from boolean to integer (0=terlambat, 1=hadir, 2=alpha)
                if (Schema::hasColumn('kehadiran', 'status_kehadiran')) {
                    $table->integer('status_kehadiran')->nullable()->change();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert absensi table
        if (Schema::hasTable('absensi')) {
            Schema::table('absensi', function (Blueprint $table) {
                if (Schema::hasColumn('absensi', 'tipe_absensi')) {
                    $table->enum('tipe_absensi', ['masuk', 'pulang', 'istirahat', 'kembali'])->change();
                }

                if (Schema::hasColumn('absensi', 'status_masuk')) {
                    $table->dropColumn('status_masuk');
                }

                if (Schema::hasColumn('absensi', 'status_kembali')) {
                    $table->dropColumn('status_kembali');
                }

                if (Schema::hasColumn('absensi', 'jam_istirahat_real')) {
                    $table->dropColumn('jam_istirahat_real');
                }

                if (Schema::hasColumn('absensi', 'jam_kembali_real')) {
                    $table->dropColumn('jam_kembali_real');
                }
            });
        }

        // Revert kehadiran table
        if (Schema::hasTable('kehadiran')) {
            Schema::table('kehadiran', function (Blueprint $table) {
                if (Schema::hasColumn('kehadiran', 'metode')) {
                    $table->enum('metode', ['online', 'rfid'])->change();
                }

                if (Schema::hasColumn('kehadiran', 'status_kehadiran')) {
                    $table->boolean('status_kehadiran')->nullable()->change();
                }
            });
        }
    }
};
