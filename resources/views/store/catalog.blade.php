<x-app-layout :title="$category?->label() ?? (! empty($filters['q']) ? __('Search results') : __('All books'))">
    @php($action = $category ? route('categories.show', $category) : route('books.index'))
    <nav class="mb-4 text-sm text-stone-500" aria-label="{{ __('Breadcrumb') }}">
        <a href="{{ route('home') }}" class="hover:text-ink-700">{{ __('Home') }}</a>
        <span class="mx-1">/</span>
        @if ($category)
            <a href="{{ route('books.index') }}" class="hover:text-ink-700">{{ __('Books') }}</a><span class="mx-1">/</span>
            <span class="text-stone-800">{{ $category->label() }}</span>
        @else
            <span class="text-stone-800">{{ __('Books') }}</span>
        @endif
    </nav>

    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div class="flex items-center gap-3">
            @if ($category)
                <span class="grid h-12 w-12 place-items-center rounded-2xl" style="background-color: {{ $category->color }}1a"><img src="{{ $category->iconUrl() }}" alt="" class="h-7 w-7"></span>
            @endif
            <div>
                <h1 class="text-2xl font-bold text-ink-900">
                    @if (! empty($filters['q']))
                        {{ __('Results for ":q"', ['q' => $filters['q']]) }}
                    @else
                        {{ $category?->label() ?? __('All books') }}
                    @endif
                </h1>
                <p class="text-sm text-stone-500">{{ $category && empty($filters['q']) ? $category->getTranslation('description') : trans_choice(':count book|:count books', $books->total()) }}</p>
            </div>
        </div>
        <form method="GET" action="{{ $action }}" class="flex items-center gap-2">
            @foreach (collect($filters)->except('sort') as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endforeach
            <label for="sort" class="text-sm text-stone-600">{{ __('Sort by') }}</label>
            <select id="sort" name="sort" onchange="this.form.submit()" class="input w-auto py-2">
                @foreach ($sorts as $sort)
                    <option value="{{ $sort }}" @selected(($filters['sort'] ?? 'newest') === $sort)>{{ __('sort.'.$sort) }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="grid gap-6 lg:grid-cols-[260px_1fr]" x-data="{ open: false }">
        <button type="button" @click="open = !open" class="btn-outline lg:hidden">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M3 5h18M6 12h12M10 19h4"/></svg>
            {{ __('Filters') }}
        </button>
        <aside :class="open ? 'block' : 'hidden'" class="lg:block">
            <form method="GET" action="{{ $action }}" class="card grid gap-5 p-5">
                <div>
                    <label for="f-q" class="label">{{ __('Search') }}</label>
                    <input id="f-q" name="q" value="{{ $filters['q'] ?? '' }}" class="input" placeholder="{{ __('Title, author, ISBN…') }}">
                </div>
                @unless ($category)
                    <div>
                        <span class="label">{{ __('Category') }}</span>
                        <ul class="grid gap-1 text-sm">
                            @foreach ($categories as $c)
                                <li><a href="{{ route('categories.show', array_merge(['category' => $c], array_filter($filters))) }}" class="block rounded px-2 py-1 hover:bg-stone-100">{{ $c->label() }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endunless
                <fieldset>
                    <legend class="label">{{ __('Price') }} ({{ __(config('midad.currency')) }})</legend>
                    <div class="flex items-center gap-2">
                        <input name="min_price" type="number" min="0" step="1" value="{{ $filters['min_price'] ?? '' }}" placeholder="{{ __('From') }}" class="input" aria-label="{{ __('Minimum price') }}">
                        <span class="text-stone-400">–</span>
                        <input name="max_price" type="number" min="0" step="1" value="{{ $filters['max_price'] ?? '' }}" placeholder="{{ __('To') }}" class="input" aria-label="{{ __('Maximum price') }}">
                    </div>
                </fieldset>
                <fieldset>
                    <legend class="label">{{ __('Rating') }}</legend>
                    <div class="grid gap-1.5">
                        @foreach ([4, 3, 2] as $r)
                            <label class="flex cursor-pointer items-center gap-2 text-sm">
                                <input type="radio" name="rating" value="{{ $r }}" @checked(($filters['rating'] ?? null) == $r) class="text-ink-700 focus:ring-ink-500">
                                <x-stars :rating="$r" /> <span>{{ __('& up') }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
                <fieldset>
                    <legend class="label">{{ __('Publication year') }}</legend>
                    <div class="flex items-center gap-2">
                        <input name="year_from" type="number" min="1000" max="2100" value="{{ $filters['year_from'] ?? '' }}" placeholder="{{ __('From') }}" class="input" aria-label="{{ __('From year') }}">
                        <span class="text-stone-400">–</span>
                        <input name="year_to" type="number" min="1000" max="2100" value="{{ $filters['year_to'] ?? '' }}" placeholder="{{ __('To') }}" class="input" aria-label="{{ __('To year') }}">
                    </div>
                </fieldset>
                <div>
                    <label for="f-lang" class="label">{{ __('Book language') }}</label>
                    <select id="f-lang" name="language" class="input">
                        <option value="">{{ __('Any') }}</option>
                        <option value="ar" @selected(($filters['language'] ?? '') === 'ar')>{{ __('Arabic') }}</option>
                        <option value="en" @selected(($filters['language'] ?? '') === 'en')>{{ __('English') }}</option>
                    </select>
                </div>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="in_stock" value="1" @checked(! empty($filters['in_stock'])) class="rounded text-ink-700 focus:ring-ink-500">
                    {{ __('In stock only') }}
                </label>
                <input type="hidden" name="sort" value="{{ $filters['sort'] ?? 'newest' }}">
                <div class="flex gap-2">
                    <button class="btn-primary flex-1">{{ __('Apply') }}</button>
                    <a href="{{ $action }}" class="btn-outline">{{ __('Reset') }}</a>
                </div>
            </form>
        </aside>

        <div>
            @if ($books->isEmpty())
                <div class="card flex flex-col items-center gap-3 p-12 text-center">
                    <img src="{{ asset('images/icons/default.svg') }}" alt="" class="h-14 w-14 opacity-60">
                    <h2 class="text-lg font-semibold">{{ __('No books match your search') }}</h2>
                    <p class="text-sm text-stone-500">{{ __('Try other words or remove some filters.') }}</p>
                    <a href="{{ route('books.index') }}" class="btn-outline">{{ __('Browse all books') }}</a>
                </div>
            @else
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 xl:grid-cols-4">
                    @foreach ($books as $book)
                        <x-book-card :book="$book" />
                    @endforeach
                </div>
                <div class="mt-8">{{ $books->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
