<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->index('categorie');
            $table->index('created_at');
            $table->fullText(['titre', 'extrait', 'contenu']);
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropIndex(['categorie']);
            $table->dropIndex(['created_at']);
            $table->dropFullText(['titre', 'extrait', 'contenu']);
        });
    }
};