<x-app-layout :title="__('Cart')">
    <h1 class="mb-6 text-2xl font-bold text-ink-900">{{ __('Shopping cart') }}</h1>

    @if ($lines->isEmpty())
        <div class="card flex flex-col items-center gap-4 p-12 text-center">
            <svg class="h-16 w-16 text-stone-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/></svg>
            <h2 class="text-lg font-semibold">{{ __('Your cart is empty.') }}</h2>
            <a href="{{ route('books.index') }}" class="btn-primary">{{ __('Browse all books') }}</a>
        </div>
    @else
        <div class="grid gap-6 lg:grid-cols-[1fr_340px]">
            <div class="card divide-y divide-stone-100">
                @foreach ($lines as $line)
                    <div class="flex gap-4 p-4">
                        <a href="{{ route('books.show', $line->book) }}" class="shrink-0"><img src="{{ $line->book->coverUrl() }}" alt="" class="h-28 w-20 rounded object-cover shadow"></a>
                        <div class="flex min-w-0 flex-1 flex-col gap-1">
                            <a href="{{ route('books.show', $line->book) }}" class="font-semibold text-ink-900 hover:underline">{{ $line->book->title }}</a>
                            <p class="text-sm text-stone-500">{{ $line->book->author }}</p>
                            <p class="text-sm">{{ money($line->book->price) }}</p>
                            <div class="mt-auto flex flex-wrap items-center gap-3">
                                <form method="POST" action="{{ route('cart.update', $line->book) }}" class="flex items-center gap-2">
                                    @csrf @method('PATCH')
                                    <label for="q{{ $line->book->id }}" class="sr-only">{{ __('Quantity') }}</label>
                                    <input id="q{{ $line->book->id }}" type="number" name="quantity" value="{{ $line->quantity }}" min="1" max="{{ min($line->book->stock, config('midad.max_quantity_per_item')) }}" class="input w-20 py-1.5 text-center" onchange="this.form.submit()">
                                    <noscript><button class="btn-outline btn-sm">{{ __('Update') }}</button></noscript>
                                </form>
                                <form method="POST" action="{{ route('cart.destroy', $line->book) }}">
                                    @csrf @method('DELETE')
                                    <button class="text-sm text-red-600 hover:underline">{{ __('Remove') }}</button>
                                </form>
                            </div>
                        </div>
                        <div class="text-end font-bold text-ink-800">{{ money($line->line_total) }}</div>
                    </div>
                @endforeach
            </div>
            <aside class="card h-fit p-5">
                <h2 class="mb-4 font-bold">{{ __('Order summary') }}</h2>
                @include('store.partials.summary')
                <a href="{{ route('checkout.create') }}" class="btn-primary mt-5 w-full">{{ __('Proceed to checkout') }}</a>
                <a href="{{ route('books.index') }}" class="btn-outline mt-2 w-full">{{ __('Continue shopping') }}</a>
            </aside>
        </div>
    @endif
</x-app-layout>
