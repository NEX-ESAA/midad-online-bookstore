<x-app-layout :title="__('Wishlist')">
    @include('store.partials.account-nav')
    <h1 class="mb-6 text-2xl font-bold text-ink-900">{{ __('My wishlist') }}</h1>
    @if ($books->isEmpty())
        <div class="card flex flex-col items-center gap-4 p-12 text-center">
            <h2 class="text-lg font-semibold">{{ __('Your wishlist is empty.') }}</h2>
            <p class="text-sm text-stone-500">{{ __('Tap the heart on any book page to save it here.') }}</p>
            <a href="{{ route('books.index') }}" class="btn-primary">{{ __('Browse all books') }}</a>
        </div>
    @else
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
            @foreach ($books as $book)
                <div class="flex flex-col gap-2">
                    <x-book-card :book="$book" />
                    <form method="POST" action="{{ route('wishlist.toggle', $book) }}">
                        @csrf
                        <button class="w-full text-sm text-red-600 hover:underline">{{ __('Remove from wishlist') }}</button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
</x-app-layout>
