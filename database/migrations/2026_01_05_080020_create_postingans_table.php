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
        if (!Schema::hasTable('postingans')) {
            Schema::create('postingans', function (Blueprint $table) {
            $table->uuid('id')->primary();
                $table->string('judul', 255)->nullable();
                $table->string('slug', 255)->unique()->nullable();
                $table->text('konten')->nullable();
                $table->string('foto')->nullable();
                $table->timestamp('published_at')->nullable();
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
        if (Schema::hasTable('postingans')) {
            Schema::drop('postingans');
        }
    }
};
