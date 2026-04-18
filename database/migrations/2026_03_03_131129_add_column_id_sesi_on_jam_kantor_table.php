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
            if (!Schema::hasColumn('jam_kantor', 'id_sesi')) {
                $table->uuid('id_sesi')->nullable()->after('id');
                $table->foreign('id_sesi')->references('id')->on('sesi');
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
