<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('postingan_tag')) {
            Schema::create('postingan_tag', function (Blueprint $table) {
                $table->foreignUuid('id_postingan')->nullable()->references('id')->on('postingans');
                $table->foreignUuid('id_tag')->nullable()->references('id')->on('tags');
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('postingan_tag')) {
            Schema::drop('postingan_tag');
        }
    }
};
