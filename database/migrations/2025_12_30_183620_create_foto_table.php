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
        if (!Schema::hasTable('foto')) {
            Schema::create('foto', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('id_referensi', 255)->nullable();
                $table->string('path', 255)->nullable();
                $table->string('type', 255)->nullable();
                $table->string('context', 255)->nullable();
                $table->timestamps();
                $table->softDeletes();  
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('foto')) {
            Schema::drop('foto');
        }
    }
};
