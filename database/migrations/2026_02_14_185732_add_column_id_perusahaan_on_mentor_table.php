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
        if (Schema::hasTable('mentor')) {
            Schema::table('mentor', function (Blueprint $table) {
                if (!Schema::hasColumn('mentor', 'id_perusahaan')) {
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
