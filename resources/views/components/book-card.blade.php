@props(['book'])
<article class="group card flex h-full flex-col overflow-hidden transition hover:-translate-y-0.5 hover:shadow-md">
    <a href="{{ route('books.show', $book) }}" class="relative block bg-stone-100 p-4">
        <img src="{{ $book->coverUrl() }}" alt="{{ __('Cover of :title', ['title' => $book->title]) }}" loading="lazy"
             class="mx-auto aspect-[2/3] w-full max-w-[160px] rounded-md object-cover shadow-md ring-1 ring-black/5 transition group-hover:scale-[1.02]">
        @if (! $book->inStock())
            <span class="badge absolute start-3 top-3 bg-stone-800 text-white">{{ __('Out of stock') }}</span>
        @elseif ($book->isLowStock())
            <span class="badge absolute start-3 top-3 bg-amber-100 text-amber-800">{{ __('Only :count left', ['count' => $book->stock]) }}</span>
        @endif
    </a>
    <div class="flex flex-1 flex-col gap-1.5 p-4">
        @if ($book->relationLoaded('category') && $book->category)
            <a href="{{ route('categories.show', $book->category) }}" class="text-xs font-medium text-gold-600 hover:underline">{{ $book->category->label() }}</a>
        @endif
        <h3 class="line-clamp-2 font-semibold leading-snug text-ink-900" @if ($book->language === 'en') dir="ltr" style="text-align: start" @endif>
            <a href="{{ route('books.show', $book) }}" class="hover:text-ink-600">{{ $book->title }}</a>
        </h3>
        <p class="line-clamp-1 text-sm text-stone-500" @if ($book->language === 'en') dir="ltr" style="text-align: start" @endif>{{ $book->author }}</p>
        <x-stars :rating="$book->rating_avg" :count="$book->rating_count" />
        <div class="mt-auto flex items-center justify-between gap-2 pt-2">
            <span class="font-bold text-ink-800">{{ money($book->price) }}</span>
            @if ($book->inStock())
                <form method="POST" action="{{ route('cart.store', $book) }}">
                    @csrf
                    <button class="btn-primary btn-sm" title="{{ __('Add to cart') }}">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l3-8H5.4M7 13L5.4 5M7 13l-2 5h13M9 21a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z"/></svg>
                        <span class="sr-only sm:not-sr-only">{{ __('Add') }}</span>
                    </button>
                </form>
            @endif
        </div>
    </div>
</article>
