<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('books.view');

        return view('admin.books.index', [
            'books' => Book::with('category')
                ->search($request->string('q')->toString())
                ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->integer('category')))
                ->latest()->paginate(15)->withQueryString(),
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('books.create');

        return view('admin.books.form', ['book' => new Book(['language' => 'ar', 'low_stock_threshold' => config('midad.low_stock_threshold'), 'is_active' => true]), 'categories' => Category::orderBy('sort_order')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('books.create');
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['title'], $data['isbn']);
        if ($request->hasFile('cover_file')) {
            $data['cover'] = $request->file('cover_file')->store('covers', 'public');
        }
        Book::create($data);

        return redirect()->route('admin.books.index')->with('success', __('Book saved.'));
    }

    public function edit(Book $book): View
    {
        Gate::authorize('books.update');

        return view('admin.books.form', ['book' => $book, 'categories' => Category::orderBy('sort_order')->get()]);
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        Gate::authorize('books.update');
        $data = $this->validated($request, $book);
        if ($request->hasFile('cover_file')) {
            $this->deleteUploadedCover($book);
            $data['cover'] = $request->file('cover_file')->store('covers', 'public');
        }
        $book->update($data);

        return redirect()->route('admin.books.index')->with('success', __('Book saved.'));
    }

    public function destroy(Book $book): RedirectResponse
    {
        Gate::authorize('books.delete');

        if ($book->orderItems()->exists()) {
            // Keep order history intact: hide the book instead of deleting it.
            $book->update(['is_active' => false]);

            return back()->with('success', __('This book has orders, so it was hidden from the store instead of deleted.'));
        }

        $this->deleteUploadedCover($book);
        $book->delete();

        return back()->with('success', __('Book deleted.'));
    }

    private function validated(Request $request, ?Book $book = null): array
    {
        $request->merge(['isbn' => preg_replace('/[^0-9X]/i', '', (string) $request->input('isbn'))]);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'isbn' => ['required', 'regex:/^(\d{9}[\dX]|\d{13})$/i', Rule::unique('books', 'isbn')->ignore($book?->id)],
            'publisher' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:3000'],
            'language' => ['required', 'in:ar,en'],
            'pages' => ['nullable', 'integer', 'min:1', 'max:20000'],
            'published_year' => ['nullable', 'integer', 'between:1000,'.(date('Y') + 1)],
            'price' => ['required', 'numeric', 'min:0', 'max:1000000'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'low_stock_threshold' => ['required', 'integer', 'min:0', 'max:1000'],
            'cover_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
        unset($data['cover_file']);

        return $data + ['is_active' => $request->boolean('is_active'), 'is_featured' => $request->boolean('is_featured')];
    }

    private function uniqueSlug(string $title, string $isbn): string
    {
        $base = Str::slug($title) ?: 'book';

        return Book::where('slug', $base)->exists() ? $base.'-'.$isbn : $base;
    }

    private function deleteUploadedCover(Book $book): void
    {
        if ($book->cover && ! str_starts_with($book->cover, 'images/')) {
            Storage::disk('public')->delete($book->cover);
        }
    }
}
