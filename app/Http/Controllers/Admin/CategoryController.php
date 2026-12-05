<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public const ICONS = ['novel', 'world', 'computer', 'medicine', 'engineering', 'science', 'growth', 'history', 'business', 'jasmine', 'default'];

    public function index(): View
    {
        Gate::authorize('categories.view');

        return view('admin.categories.index', ['categories' => Category::withCount('books')->orderBy('sort_order')->get()]);
    }

    public function create(): View
    {
        Gate::authorize('categories.create');

        return view('admin.categories.form', ['category' => new Category(['is_active' => true, 'color' => '#1F5F8B', 'icon' => 'default']), 'icons' => self::ICONS]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('categories.create');
        $data = $this->validated($request);
        $category = Category::create($data);
        $this->saveEnglish($category, $request);

        return redirect()->route('admin.categories.index')->with('success', __('Category saved.'));
    }

    public function edit(Category $category): View
    {
        Gate::authorize('categories.update');

        return view('admin.categories.form', ['category' => $category, 'icons' => self::ICONS]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        Gate::authorize('categories.update');
        $oldName = $category->name;
        $category->update($this->validated($request, $category));
        if ($oldName !== $category->name) {
            $category->renameTranslationKey($oldName, $category->name);
        }
        $this->saveEnglish($category, $request);

        return redirect()->route('admin.categories.index')->with('success', __('Category saved.'));
    }

    public function destroy(Category $category): RedirectResponse
    {
        Gate::authorize('categories.delete');

        if ($category->books()->exists()) {
            return back()->with('error', __('Move or delete the books in this category first.'));
        }
        $category->delete();

        return back()->with('success', __('Category deleted.'));
    }

    private function validated(Request $request, ?Category $category = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'name_en' => ['nullable', 'string', 'max:100'],
            'slug' => ['nullable', 'alpha_dash', 'max:100', Rule::unique('categories', 'slug')->ignore($category?->id)],
            'description' => ['nullable', 'string', 'max:500'],
            'icon' => ['required', Rule::in(self::ICONS)],
            'color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
        $slug = ($data['slug'] ?? null) ?: Str::slug($data['name_en'] ?? '');
        if (! $slug || Category::where('slug', $slug)->whereKeyNot($category?->id)->exists()) {
            $slug = ($slug ?: 'category').'-'.Str::lower(Str::random(4));
        }
        $data['slug'] = $slug;
        $data['sort_order'] = $data['sort_order'] ?? 0;
        unset($data['name_en']);

        return $data + ['is_active' => $request->boolean('is_active')];
    }

    /** The Arabic name lives in the table; Multira keeps the English one in lang/en.json. */
    private function saveEnglish(Category $category, Request $request): void
    {
        if ($request->filled('name_en')) {
            $category->addTranslationToJson($category->name, 'en', $request->string('name_en')->toString());
        }
    }
}
