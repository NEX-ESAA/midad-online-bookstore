<x-app-layout :title="$book->title">
    @php($ltr = $book->language === 'en')
    <nav class="mb-4 text-sm text-stone-500" aria-label="{{ __('Breadcrumb') }}">
        <a href="{{ route('home') }}" class="hover:text-ink-700">{{ __('Home') }}</a><span class="mx-1">/</span>
        <a href="{{ route('categories.show', $book->category) }}" class="hover:text-ink-700">{{ $book->category->label() }}</a><span class="mx-1">/</span>
        <span class="text-stone-800">{{ \Illuminate\Support\Str::limit($book->title, 50) }}</span>
    </nav>

    <section class="card grid gap-8 p-6 md:grid-cols-[minmax(0,320px)_1fr] lg:p-8">
        <div class="rounded-2xl bg-stone-100 p-6">
            <img src="{{ $book->coverUrl() }}" alt="{{ __('Cover of :title', ['title' => $book->title]) }}"
                 class="mx-auto aspect-[2/3] w-full max-w-[260px] rounded-lg object-cover shadow-xl ring-1 ring-black/5">
        </div>
        <div class="flex flex-col gap-4">
            <a href="{{ route('categories.show', $book->category) }}" class="text-sm font-semibold text-gold-600 hover:underline">{{ $book->category->label() }}</a>
            <h1 class="text-2xl font-bold leading-snug text-ink-900 sm:text-3xl"><bdi>{{ $book->title }}</bdi></h1>
            <p class="text-stone-600">{{ __('By') }} <a href="{{ route('books.index', ['q' => $book->author]) }}" class="font-semibold text-ink-700 hover:underline"><bdi>{{ $book->author }}</bdi></a></p>
            <div class="flex flex-wrap items-center gap-3">
                <x-stars :rating="$book->rating_avg" size="h-5 w-5" />
                <a href="#reviews" class="text-sm text-stone-500 hover:underline">{{ number_format($book->rating_avg, 1) }} · {{ trans_choice(':count review|:count reviews', $book->rating_count) }}</a>
            </div>
            <p class="text-3xl font-bold text-ink-800">{{ money($book->price) }}</p>

            <div class="text-sm">
                @if (! $book->inStock())
                    <span class="badge bg-stone-800 text-white">{{ __('Out of stock') }}</span>
                @elseif ($book->isLowStock())
                    <span class="badge bg-amber-100 text-amber-800">{{ __('Only :count left', ['count' => $book->stock]) }}</span>
                @else
                    <span class="badge bg-emerald-100 text-emerald-800">{{ __('In stock') }}</span>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-3">
                @if ($book->inStock())
                    <form method="POST" action="{{ route('cart.store', $book) }}" class="flex items-center gap-2">
                        @csrf
                        <label for="qty" class="sr-only">{{ __('Quantity') }}</label>
                        <input id="qty" type="number" name="quantity" value="1" min="1" max="{{ min($book->stock, config('midad.max_quantity_per_item')) }}" class="input w-20 text-center">
                        <button class="btn-primary px-6">{{ __('Add to cart') }}</button>
                    </form>
                @endif
                @auth
                    <form method="POST" action="{{ route('wishlist.toggle', $book) }}">
                        @csrf
                        <button class="btn-outline" aria-pressed="{{ $inWishlist ? 'true' : 'false' }}">
                            <svg class="h-5 w-5 {{ $inWishlist ? 'fill-red-500 text-red-500' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>
                            {{ $inWishlist ? __('In your wishlist') : __('Add to wishlist') }}
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-outline">{{ __('Log in to save to wishlist') }}</a>
                @endauth
            </div>

            <dl class="mt-2 grid grid-cols-2 gap-x-6 gap-y-3 rounded-xl bg-stone-50 p-4 text-sm sm:grid-cols-3">
                <div><dt class="text-stone-500">{{ __('ISBN') }}</dt><dd class="font-medium"><bdi>{{ $book->isbn }}</bdi></dd></div>
                <div><dt class="text-stone-500">{{ __('Publisher') }}</dt><dd class="font-medium">{{ $book->publisher ?: '—' }}</dd></div>
                <div><dt class="text-stone-500">{{ __('Publication year') }}</dt><dd class="font-medium">{{ $book->published_year ?: '—' }}</dd></div>
                <div><dt class="text-stone-500">{{ __('Pages') }}</dt><dd class="font-medium">{{ $book->pages ?: '—' }}</dd></div>
                <div><dt class="text-stone-500">{{ __('Book language') }}</dt><dd class="font-medium">{{ $book->language === 'ar' ? __('Arabic') : __('English') }}</dd></div>
                <div><dt class="text-stone-500">{{ __('Category') }}</dt><dd class="font-medium">{{ $book->category->label() }}</dd></div>
            </dl>

            <div>
                <h2 class="mb-2 font-semibold text-ink-900">{{ __('About this book') }}</h2>
                <p class="leading-8 text-stone-700">{{ $book->description }}</p>
            </div>
        </div>
    </section>

    @if ($alsoBought->isNotEmpty())
        @include('store.partials.book-row', ['title' => __('Customers also bought'), 'books' => $alsoBought->take(4)])
    @endif

    <section id="reviews" class="mt-12 grid gap-6 lg:grid-cols-[300px_1fr]">
        <div class="card h-fit p-6">
            <h2 class="text-lg font-bold text-ink-900">{{ __('Ratings & reviews') }}</h2>
            <div class="mt-3 flex items-center gap-3">
                <span class="text-4xl font-bold text-ink-900">{{ number_format($book->rating_avg, 1) }}</span>
                <div><x-stars :rating="$book->rating_avg" /><p class="text-xs text-stone-500">{{ trans_choice(':count review|:count reviews', $book->rating_count) }}</p></div>
            </div>
            <div class="mt-4 grid gap-1.5">
                @for ($r = 5; $r >= 1; $r--)
                    @php($n = $ratingBreakdown[$r] ?? 0)
                    <div class="flex items-center gap-2 text-xs">
                        <span class="w-3">{{ $r }}</span>
                        <div class="h-2 flex-1 overflow-hidden rounded-full bg-stone-100"><div class="h-full rounded-full bg-gold-400" style="width: {{ $book->rating_count ? round($n / $book->rating_count * 100) : 0 }}%"></div></div>
                        <span class="w-6 text-end text-stone-500">{{ $n }}</span>
                    </div>
                @endfor
            </div>

            <div class="mt-6 border-t border-stone-100 pt-4">
                @auth
                    @if ($canReview)
                        <form method="POST" action="{{ route('reviews.store', $book) }}" class="grid gap-3" x-data="{ rating: {{ old('rating', $myReview->rating ?? 5) }} }">
                            @csrf
                            <h3 class="font-semibold">{{ $myReview ? __('Update your review') : __('Write a review') }}</h3>
                            @if ($myReview && ! $myReview->is_approved)
                                <p class="rounded-lg bg-amber-50 p-2 text-xs text-amber-800">{{ __('Your review is waiting for moderation.') }}</p>
                            @endif
                            <fieldset>
                                <legend class="sr-only">{{ __('Rating') }}</legend>
                                <div class="flex gap-1" dir="ltr">
                                    @for ($r = 1; $r <= 5; $r++)
                                        <label class="cursor-pointer">
                                            <input type="radio" name="rating" value="{{ $r }}" x-model.number="rating" class="sr-only">
                                            <svg class="h-7 w-7" :class="rating >= {{ $r }} ? 'text-gold-400' : 'text-stone-300'" viewBox="0 0 20 20" fill="currentColor"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9l-5.2 2.7 1-5.8L1.5 7.7l5.9-.9z"/></svg>
                                            <span class="sr-only">{{ $r }}</span>
                                        </label>
                                    @endfor
                                </div>
                            </fieldset>
                            <label for="comment" class="sr-only">{{ __('Comment') }}</label>
                            <textarea id="comment" name="comment" rows="3" maxlength="1000" class="input" placeholder="{{ __('What did you think of this book?') }}">{{ old('comment', $myReview->comment ?? '') }}</textarea>
                            <x-input-error :messages="$errors->get('rating')" />
                            <button class="btn-primary">{{ __('Submit review') }}</button>
                        </form>
                    @else
                        <p class="text-sm text-stone-500">{{ __('You can review this book after it has been delivered to you.') }}</p>
                    @endif
                @else
                    <p class="text-sm text-stone-500"><a href="{{ route('login') }}" class="font-semibold text-ink-700 hover:underline">{{ __('Log in') }}</a> {{ __('to review books you have bought.') }}</p>
                @endauth
            </div>
        </div>

        <div class="grid h-fit gap-4">
            @forelse ($reviews as $review)
                <article class="card p-5">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="grid h-10 w-10 place-items-center rounded-full bg-ink-100 font-bold text-ink-700">{{ mb_substr($review->user->name, 0, 1) }}</span>
                            <div>
                                <p class="font-semibold">{{ $review->user->name }}</p>
                                <p class="text-xs text-stone-500">{{ $review->created_at->translatedFormat('j F Y') }}</p>
                            </div>
                        </div>
                        <x-stars :rating="$review->rating" />
                    </div>
                    @if ($review->comment)<p class="mt-3 leading-7 text-stone-700">{{ $review->comment }}</p>@endif
                </article>
            @empty
                <div class="card p-8 text-center text-stone-500">{{ __('No reviews yet.') }}</div>
            @endforelse
            {{ $reviews->fragment('reviews')->links() }}
        </div>
    </section>
</x-app-layout>
