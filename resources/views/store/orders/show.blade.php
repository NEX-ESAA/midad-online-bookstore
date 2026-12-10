<x-app-layout :title="__('Order :number', ['number' => $order->number])">
    @include('store.partials.account-nav')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-ink-900">{{ __('Order') }} <span dir="ltr" class="font-mono">{{ $order->number }}</span></h1>
            <p class="text-sm text-stone-500">{{ __('Placed on :date', ['date' => $order->created_at->translatedFormat('j F Y'.__(', ').'H:i')]) }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            @if ($order->payment_method === 'card' && $order->payment_status === 'pending' && $order->status !== 'cancelled')
                <a href="{{ route('payments.create', $order) }}" class="btn-gold">{{ __('Pay now') }}</a>
            @endif
            @if ($order->status === 'processing')
                <form method="POST" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('{{ __('Cancel this order?') }}')">
                    @csrf
                    <button class="btn-outline text-red-600">{{ __('Cancel order') }}</button>
                </form>
            @endif
        </div>
    </div>

    {{-- Tracking timeline --}}
    <section class="card mb-6 p-6">
        <h2 class="mb-5 font-bold">{{ __('Order tracking') }}</h2>
        <ol class="grid gap-6 sm:grid-cols-{{ count($order->timeline()) }}">
            @foreach ($order->timeline() as $index => [$step, $reached, $at])
                <li class="relative flex items-start gap-3 sm:flex-col sm:items-center sm:text-center">
                    @if (! $loop->last)
                        <span class="absolute start-5 top-10 hidden h-0.5 w-full sm:block {{ $order->timeline()[$index + 1][1] ? ($step === 'processing' && $order->status === 'cancelled' ? 'bg-red-300' : 'bg-emerald-400') : 'bg-stone-200' }}" aria-hidden="true"></span>
                    @endif
                    <span @class(['relative z-10 grid h-10 w-10 shrink-0 place-items-center rounded-full text-white',
                        'bg-red-500' => $step === 'cancelled',
                        'bg-emerald-500' => $reached && $step !== 'cancelled',
                        'bg-stone-200 text-stone-500' => ! $reached])>
                        @if ($step === 'cancelled') ✕ @elseif ($reached) ✓ @else {{ $index + 1 }} @endif
                    </span>
                    <span>
                        <span class="block font-semibold">{{ __('status.'.$step) }}</span>
                        <span class="text-xs text-stone-500">{{ $at ? $at->translatedFormat('j M Y'.__(', ').'H:i') : __('Pending') }}</span>
                    </span>
                </li>
            @endforeach
        </ol>
    </section>

    <div class="grid gap-6 lg:grid-cols-[1fr_340px]">
        <section class="card divide-y divide-stone-100">
            @foreach ($order->items as $item)
                <div class="flex items-center gap-4 p-4">
                    @if ($item->book)
                        <a href="{{ route('books.show', $item->book) }}"><img src="{{ $item->book->coverUrl() }}" alt="" class="h-20 w-14 rounded object-cover shadow"></a>
                    @endif
                    <div class="min-w-0 flex-1">
                        <p class="font-semibold">{{ $item->title }}</p>
                        <p class="text-sm text-stone-500">{{ money($item->price) }} × {{ $item->quantity }}</p>
                        @if ($order->status === 'delivered' && $item->book)
                            <a href="{{ route('books.show', $item->book) }}#reviews" class="text-sm font-medium text-ink-600 hover:underline">{{ __('Rate this book') }}</a>
                        @endif
                    </div>
                    <p class="font-bold">{{ money($item->line_total) }}</p>
                </div>
            @endforeach
        </section>
        <aside class="grid h-fit gap-4">
            <div class="card p-5">
                <h2 class="mb-3 font-bold">{{ __('Summary') }}</h2>
                @include('store.partials.summary', ['subtotal' => (float) $order->subtotal, 'shipping' => (float) $order->shipping])
            </div>
            <div class="card p-5 text-sm">
                <h2 class="mb-2 font-bold">{{ __('Payment') }}</h2>
                <p>{{ $order->payment_method === 'card' ? __('Credit / debit card') : __('Cash on delivery') }} — <x-status-badge :status="$order->payment_status" /></p>
                @if ($order->card_last4)<p class="mt-1 text-stone-500"><bdi>•••• {{ $order->card_last4 }} · {{ $order->payment_reference }}</bdi></p>@endif
            </div>
            <div class="card p-5 text-sm">
                <h2 class="mb-2 font-bold">{{ __('Shipping address') }}</h2>
                <p>{{ $order->ship_recipient }} · <span dir="ltr">{{ $order->ship_phone }}</span></p>
                <p class="text-stone-600">{{ $order->ship_city }}{{ __(', ') }}{{ $order->ship_address }}</p>
                @if ($order->notes)<p class="mt-2 text-stone-500">{{ __('Notes') }}: {{ $order->notes }}</p>@endif
            </div>
        </aside>
    </div>
</x-app-layout>
