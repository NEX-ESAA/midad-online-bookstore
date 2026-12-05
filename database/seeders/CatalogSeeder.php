<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/** Loads categories and books from database/data/*.json (covers are already in public/images/covers). */
class CatalogSeeder extends Seeder
{
    private const ICONS = [
        'arabic-novels' => 'novel', 'world-novels' => 'world', 'computer-science' => 'computer',
        'medicine' => 'medicine', 'engineering' => 'engineering', 'science' => 'science',
        'self-development' => 'growth', 'history' => 'history', 'business' => 'business', 'syrian-literature' => 'jasmine',
    ];

    private const DESCRIPTIONS_EN = [
        'arabic-novels' => 'Classic and contemporary Arabic fiction.',
        'world-novels' => 'World literature masterpieces in Arabic translation.',
        'computer-science' => 'Programming, algorithms, AI and networking references.',
        'medicine' => 'Anatomy, physiology, pathology and pharmacology references.',
        'engineering' => 'Mechanical, electrical and civil engineering textbooks.',
        'science' => 'Physics, chemistry, biology and mathematics.',
        'syrian-literature' => 'Novels, stories and poetry by Syrian writers, from the classics to contemporary works.',
        'self-development' => 'Habits, productivity and better thinking.',
        'history' => 'Arab history, Islamic civilization and world history.',
        'business' => 'Entrepreneurship, management, economics and money.',
    ];

    public function run(): void
    {
        $categories = [];
        foreach (json_decode(File::get(database_path('data/categories.json')), true) as $i => $row) {
            $category = Category::create([
                'name' => $row['name'],
                'slug' => $row['slug'],
                'description' => $row['description'],
                'icon' => self::ICONS[$row['slug']] ?? 'default',
                'color' => $row['color'],
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
            // Multira keeps the English versions in lang/en.json, keyed by the Arabic text.
            $category->addTranslationToJson($row['name'], 'en', $row['name_en']);
            $category->addTranslationToJson($row['description'], 'en', self::DESCRIPTIONS_EN[$row['slug']]);
            $categories[$row['slug']] = $category;
        }

        foreach (json_decode(File::get(database_path('data/books.json')), true) as $row) {
            $slug = Str::slug($row['title']) ?: 'book';
            Book::create([
                'category_id' => $categories[$row['category']]->id,
                'title' => $row['title'],
                'slug' => Book::where('slug', $slug)->exists() || $slug === 'book' ? $slug.'-'.$row['isbn'] : $slug,
                'author' => $row['author'],
                'publisher' => $row['publisher'],
                'isbn' => $row['isbn'],
                'description' => $row['description'],
                'language' => $row['language'],
                'pages' => $row['pages'],
                'published_year' => $row['published_year'],
                'price' => $row['price'],
                'stock' => $row['stock'],
                'low_stock_threshold' => config('midad.low_stock_threshold'),
                'cover' => $row['cover'],
                'is_active' => true,
                'is_featured' => $row['is_featured'],
            ]);
        }
    }
}
