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
        if (Schema::hasTable('jam_kantor')) {
            Schema::table('jam_kantor', function (Blueprint $table) {
                if (!Schema::hasColumn('jam_kantor', 'id_perusahaan')) {
                    $table->foreignUuid('id_perusahaan')->after('id')->nullable()->references('id')->on('perusahaan');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
