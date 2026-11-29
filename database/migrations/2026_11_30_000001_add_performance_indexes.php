<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->index(['status', 'created_at'], 'articles_status_created_at_idx');
            $table->index(['status', 'categorie', 'created_at'], 'articles_status_cat_created_at_idx');
        });

        Schema::table('comments', function (Blueprint $table) {
            $table->index(['article_id', 'created_at'], 'comments_article_created_at_idx');
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropIndex('articles_status_created_at_idx');
            $table->dropIndex('articles_status_cat_created_at_idx');
        });

        Schema::table('comments', function (Blueprint $table) {
            $table->dropIndex('comments_article_created_at_idx');
        });
    }
};