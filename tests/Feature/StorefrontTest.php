<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use App\Support\ArabicText;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render(): void
    {
        $book = Book::first();
        foreach ([route('home'), route('books.index'), route('categories.show', $book->category), route('books.show', $book), route('cart.index'), route('login'), route('register')] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_arabic_is_the_default_rtl_language(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('dir="rtl"', false)->assertSee('الأكثر مبيعاً');
    }

    public function test_arabic_normalization(): void
    {
        $this->assertSame(ArabicText::normalize('إحمد'), ArabicText::normalize('احمد'));
        $this->assertSame(ArabicText::normalize('مكتبة'), ArabicText::normalize('مكتبه'));
        $this->assertSame(ArabicText::normalize('مستشفى'), ArabicText::normalize('مستشفي'));
        $this->assertSame('الايام', ArabicText::normalize('الأَيّام'));
    }

    public function test_search_ignores_hamza_and_taa_marbuta_variants(): void
    {
        $this->get(route('books.index', ['q' => 'الايام']))->assertOk()->assertSee('الأيام');
        $this->get(route('books.index', ['q' => 'احلام مستغانمي']))->assertOk()->assertSee('ذاكرة الجسد');
        $this->get(route('books.index', ['q' => '9780132350884']))->assertOk()->assertSee('Clean Code');
        $this->get(route('books.index', ['q' => 'clean code']))->assertOk()->assertSee('Clean Code');
    }

    public function test_filters_and_sorting(): void
    {
        $response = $this->get(route('books.index', ['min_price' => 300, 'sort' => 'price_asc']))->assertOk();
        $books = $response->viewData('books');
        $this->assertTrue($books->every(fn ($b) => $b->price >= 300));
        $this->assertSame($books->pluck('price')->sort()->values()->all(), $books->pluck('price')->values()->all());

        $books = $this->get(route('books.index', ['year_from' => 2010, 'year_to' => 2012, 'language' => 'en']))->viewData('books');
        $this->assertTrue($books->every(fn ($b) => $b->published_year >= 2010 && $b->published_year <= 2012 && $b->language === 'en'));

        $books = $this->get(route('books.index', ['rating' => 4]))->viewData('books');
        $this->assertTrue($books->every(fn ($b) => $b->rating_avg >= 4));
    }

    public function test_category_page_lists_only_its_books(): void
    {
        $category = Category::where('slug', 'medicine')->first();
        $books = $this->get(route('categories.show', $category))->assertOk()->viewData('books');
        $this->assertTrue($books->every(fn ($b) => $b->category_id === $category->id));
    }

    public function test_viewing_a_book_is_recorded_for_recommendations(): void
    {
        $user = User::where('email', 'mohammed@example.com')->first();
        $book = Book::where('title', 'Clean Code')->first();
        $this->actingAs($user)->get(route('books.show', $book))->assertOk();
        $this->actingAs($user)->get(route('books.show', $book))->assertOk();
        $this->assertDatabaseHas('book_views', ['user_id' => $user->id, 'book_id' => $book->id, 'views' => 2]);
    }
}
