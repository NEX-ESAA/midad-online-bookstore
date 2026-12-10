<x-app-layout>
    {{-- Hero slider: SVG artwork behind HTML text, so it stays sharp and translates. --}}
    @php
        $slides = [
            ['hero-1', __('Your library, from the novel to the reference'), __('Arabic classics, world fiction and academic books, delivered to your door.'), route('books.index'), __('Browse all books')],
            ['hero-2', __('References for students and researchers'), __('Medicine, engineering, computer science and more, at student-friendly prices.'), route('books.index', ['sort' => 'bestselling']), __('See bestsellers')],
            ['hero-3', __('Free shipping on orders over :amount', ['amount' => money(config('midad.free_shipping_from'))]), __('Pay cash on delivery or by card.'), route('books.index', ['sort' => 'newest']), __('Shop now')],
        ];
    @endphp
    <section x-data="{ i: 0, n: {{ count($slides) }} }" x-init="setInterval(() => i = (i + 1) % n, 6000)"
             class="relative -mt-2 overflow-hidden rounded-3xl bg-ink-900 text-white shadow-lg" aria-roledescription="carousel">
        @foreach ($slides as $k => [$image, $heading, $text, $link, $cta])
            <div x-show="i === {{ $k }}" @if ($k) x-cloak @endif x-transition.opacity.duration.500ms class="relative">
                <img src="{{ asset('images/banners/'.$image.'.svg') }}" alt="" class="absolute inset-0 h-full w-full object-cover ltr:-scale-x-100">
                <div class="relative flex min-h-[260px] flex-col justify-center gap-4 p-8 sm:min-h-[340px] sm:p-12 lg:max-w-[55%]">
                    <h1 class="text-2xl font-bold leading-tight sm:text-4xl">{{ $heading }}</h1>
                    <p class="max-w-lg text-ink-100 sm:text-lg">{{ $text }}</p>
                    <div><a href="{{ $link }}" class="btn-gold">{{ $cta }}</a></div>
                </div>
            </div>
        @endforeach
        <div class="absolute bottom-4 start-8 flex gap-2 sm:start-12">
            @foreach ($slides as $k => $slide)
                <button @click="i = {{ $k }}" class="h-2 rounded-full transition-all" :class="i === {{ $k }} ? 'w-8 bg-gold-400' : 'w-2 bg-white/50'" aria-label="{{ __('Slide :n', ['n' => $k + 1]) }}"></button>
            @endforeach
        </div>
    </section>

    {{-- Categories --}}
    <section class="mt-10">
        <div class="mb-4 flex items-end justify-between">
            <h2 class="section-title">{{ __('Browse by category') }}</h2>
            <a href="{{ route('books.index') }}" class="text-sm font-medium text-ink-600 hover:underline">{{ __('All books') }}</a>
        </div>
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5 xl:grid-cols-5">
            @foreach ($categories as $category)
                <a href="{{ route('categories.show', $category) }}" class="card group flex flex-col items-center gap-2 p-4 text-center transition hover:-translate-y-0.5 hover:shadow-md">
                    <span class="grid h-14 w-14 place-items-center rounded-2xl" style="background-color: {{ $category->color }}1a">
                        <img src="{{ $category->iconUrl() }}" alt="" class="h-8 w-8">
                    </span>
                    <span class="text-sm font-semibold text-ink-900">{{ $category->label() }}</span>
                    <span class="text-xs text-stone-500">{{ trans_choice(':count book|:count books', $category->books_count) }}</span>
                </a>
            @endforeach
        </div>
    </section>

    @if ($recommended->isNotEmpty())
        @include('store.partials.book-row', ['title' => __('Recommended for you'), 'subtitle' => __('Based on what you bought, saved and viewed'), 'books' => $recommended])
    @endif

    @include('store.partials.book-row', ['title' => __('Bestsellers'), 'books' => $bestSellers, 'link' => route('books.index', ['sort' => 'bestselling'])])

    @if ($featured->isNotEmpty())
        @include('store.partials.book-row', ['title' => __("Editors' picks"), 'books' => $featured])
    @endif

    @include('store.partials.book-row', ['title' => __('New releases'), 'books' => $newest, 'link' => route('books.index', ['sort' => 'newest'])])

    {{-- Why Antika --}}
    <section class="mt-12 grid gap-4 sm:grid-cols-3">
        @foreach ([
            ['M5 13l4 4L19 7', __('Checked editions'), __('Every title is checked by ISBN, author and edition.')],
            ['M3 7h13v10H3zM16 10h4l1 3v4h-5', __('Fast delivery'), __('Free shipping on orders over :amount', ['amount' => money(config('midad.free_shipping_from'))])],
            ['M3 10h18M5 6h14a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z', __('Pay your way'), __('Cash on delivery or card payment.')],
        ] as [$icon, $heading, $text])
            <div class="card flex items-start gap-4 p-5">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-gold-50 text-gold-600">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                </span>
                <div>
                    <h3 class="font-semibold text-ink-900">{{ $heading }}</h3>
                    <p class="mt-1 text-sm text-stone-600">{{ $text }}</p>
                </div>
            </div>
        @endforeach
    </section>
</x-app-layout>
