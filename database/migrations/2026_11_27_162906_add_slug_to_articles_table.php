<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {$table->string('slug')->nullable()->after('titre');
        });

        // Générer un slug unique pour chaque article déjà existant
        $articles = DB::table('articles')->select('id', 'titre')->get();$usedSlugs = [];

        foreach ($articles as$article) {
            $baseSlug = Str::slug($article->titre) ?: 'article';
            $slug =$baseSlug;
            $counter = 2;

            while (in_array($slug, $usedSlugs, true)) {$slug = $baseSlug . '-' .$counter;
                $counter++;
            }

            $usedSlugs[] =$slug;

            DB::table('articles')
                ->where('id', $article->id)
                ->update(['slug' => $slug]);
        }

        Schema::table('articles', function (Blueprint $table) {$table->string('slug')->nullable(false)->unique()->change();
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropUnique(['slug']);$table->dropColumn('slug');
        });
    }
};