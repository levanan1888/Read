<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            // post_type: 'personal' = bài của bạn, 'crawled' = crawl từ web khác, 'scrapbook' = Góc Ảnh Ghibli & Chill
            $table->string('post_type')->default('personal')->after('author');
            // source_url: lưu link gốc cho bài crawled
            $table->string('source_url', 500)->nullable()->after('post_type');
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn(['post_type', 'source_url']);
        });
    }
};
