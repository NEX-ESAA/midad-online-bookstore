<section class="mt-12">
    <div class="mb-4 flex items-end justify-between gap-4">
        <div>
            <h2 class="section-title">{{ $title }}</h2>
            @isset($subtitle)<p class="mt-1 text-sm text-stone-500">{{ $subtitle }}</p>@endisset
        </div>
        @isset($link)<a href="{{ $link }}" class="shrink-0 text-sm font-medium text-ink-600 hover:underline">{{ __('View all') }}</a>@endisset
    </div>
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
        @foreach ($books as $book)
            <x-book-card :book="$book" />
        @endforeach
    </div>
</section>
