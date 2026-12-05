<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Support\Recommender;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request, Recommender $recommender): View
    {
        return view('store.home', [
            'categories' => Category::active()->withCount(['books' => fn ($q) => $q->active()])->get(),
            'featured' => Book::active()->with('category')->where('is_featured', true)->latest()->limit(8)->get(),
            'newest' => Book::active()->with('category')->orderByDesc('published_year')->limit(8)->get(),
            'bestSellers' => $recommender->bestSellers(8),
            'recommended' => $request->user() ? $recommender->forUser($request->user(), 8) : collect(),
        ]);
    }
}
