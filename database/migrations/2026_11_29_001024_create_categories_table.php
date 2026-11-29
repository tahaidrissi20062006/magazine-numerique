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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->timestamps();
        });

        // إدراج الأقسام الافتراضية + أي قسم مستخدم حالياً في جدول المقالات
        $defaults = ['Culture', 'Mode', 'Art', 'Style de vie'];
        $existing = Schema::hasTable('articles')
            ? DB::table('articles')->whereNotNull('categorie')->distinct()->pluck('categorie')->toArray()
            : [];

        $categories = array_unique(array_merge($defaults, $existing));

        foreach ($categories as $catName) {
            if (trim($catName) !== '') {
                DB::table('categories')->insert([
                    'name' => $catName,
                    'slug' => Str::slug($catName),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};