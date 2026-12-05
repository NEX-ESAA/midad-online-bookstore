<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public const SORTS = [
        'newest' => ['published_year', 'desc'],
        'price_asc' => ['price', 'asc'],
        'price_desc' => ['price', 'desc'],
        'rating' => ['rating_avg', 'desc'],
        'bestselling' => ['sales_count', 'desc'],
    ];

    public function index(Request $request): View
    {
        return $this->listing($request, null);
    }

    public function category(Request $request, Category $category): View
    {
        abort_unless($category->is_active, 404);

        return $this->listing($request, $category);
    }

    private function listing(Request $request, ?Category $category): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'year_from' => ['nullable', 'integer', 'between:1000,2100'],
            'year_to' => ['nullable', 'integer', 'between:1000,2100'],
            'language' => ['nullable', 'in:ar,en'],
            'in_stock' => ['nullable', 'boolean'],
            'sort' => ['nullable', 'in:'.implode(',', array_keys(self::SORTS))],
        ]);

        [$column, $direction] = self::SORTS[$filters['sort'] ?? 'newest'];

        $books = Book::active()->with('category')
            ->when($category, fn ($q) => $q->where('category_id', $category->id))
            ->search($filters['q'] ?? null)
            ->when(isset($filters['min_price']), fn ($q) => $q->where('price', '>=', $filters['min_price']))
            ->when(isset($filters['max_price']), fn ($q) => $q->where('price', '<=', $filters['max_price']))
            ->when(isset($filters['rating']), fn ($q) => $q->where('rating_avg', '>=', $filters['rating']))
            ->when(isset($filters['year_from']), fn ($q) => $q->where('published_year', '>=', $filters['year_from']))
            ->when(isset($filters['year_to']), fn ($q) => $q->where('published_year', '<=', $filters['year_to']))
            ->when(isset($filters['language']), fn ($q) => $q->where('language', $filters['language']))
            ->when(! empty($filters['in_stock']), fn ($q) => $q->where('stock', '>', 0))
            ->orderBy($column, $direction)
            ->orderBy('id')
            ->paginate(12)
            ->withQueryString();

        return view('store.catalog', [
            'books' => $books,
            'category' => $category,
            'categories' => Category::active()->get(),
            'filters' => $filters,
            'sorts' => array_keys(self::SORTS),
        ]);
    }
}
