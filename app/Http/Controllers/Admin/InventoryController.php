<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('inventory.view');

        return view('admin.inventory.index', [
            'books' => Book::with('category')
                ->when($request->input('filter', 'low') === 'low', fn ($q) => $q->lowStock())
                ->when($request->input('filter') === 'out', fn ($q) => $q->where('stock', 0))
                ->search($request->string('q')->toString())
                ->orderBy('stock')->paginate(20)->withQueryString(),
            'filter' => $request->input('filter', 'low'),
            'lowCount' => Book::lowStock()->count(),
            'outCount' => Book::where('stock', 0)->count(),
        ]);
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        Gate::authorize('inventory.update');
        $book->update($request->validate([
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'low_stock_threshold' => ['required', 'integer', 'min:0', 'max:1000'],
        ]));

        return back()->with('success', __('Stock updated for :title.', ['title' => $book->title]));
    }
}
