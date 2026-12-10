<x-admin-layout :title="__('Order :number', ['number' => $order->number])">
    <div class="mb-4"><a href="{{ route('admin.orders.index') }}" class="text-sm text-brand-500 hover:underline"><span class="inline-block rtl:rotate-180">←</span> {{ __('All orders') }}</a></div>
    <div class="grid gap-6 xl:grid-cols-[1fr_340px]">
        <div class="grid h-fit gap-6">
            <section class="card p-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3"><h2 class="text-lg font-bold">{{ __('Status') }}</h2><x-status-badge :status="$order->status" class="text-sm" /></div>
                    @can('orders.update')
                        @if ($order->nextStatuses())
                            <div class="flex flex-wrap gap-2">
                                @foreach ($order->nextStatuses() as $next)
                                    <form method="POST" action="{{ route('admin.orders.status', $order) }}" @if ($next === 'cancelled') onsubmit="return confirm('{{ __('Cancel this order? Stock will be returned.') }}')" @endif>
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="{{ $next }}">
                                        <button @class(['btn-sm btn', 'border border-red-200 bg-white text-red-600 hover:bg-red-50' => $next === 'cancelled', 'bg-brand-500 text-white hover:bg-brand-500' => $next !== 'cancelled'])>
                                            {{ __('Mark as :status', ['status' => __('status.'.$next)]) }}
                                        </button>
                                    </form>
                                @endforeach
                            </div>
                        @else
                            <span class="text-sm text-gray-500">{{ __('This order is closed.') }}</span>
                        @endif
                    @endcan
                </div>
                <ol class="mt-5 grid gap-2 text-sm sm:grid-cols-4">
                    @foreach ([['processing', $order->created_at], ['shipped', $order->shipped_at], ['delivered', $order->delivered_at], ['cancelled', $order->cancelled_at]] as [$step, $at])
                        <li @class(['rounded-lg border p-3', 'border-emerald-200 bg-emerald-50' => $at && $step !== 'cancelled', 'border-red-200 bg-red-50' => $at && $step === 'cancelled', 'border-gray-200 text-gray-400' => ! $at])>
                            <p class="font-semibold">{{ __('status.'.$step) }}</p>
                            <p class="text-xs">{{ $at ? $at->translatedFormat('j M Y'.__(', ').'H:i') : '—' }}</p>
                        </li>
                    @endforeach
                </ol>
            </section>
            <section class="card overflow-x-auto">
                <table class="table-base">
                    <thead><tr><th>{{ __('Book') }}</th><th>{{ __('Price') }}</th><th>{{ __('Quantity') }}</th><th>{{ __('Total') }}</th></tr></thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($order->items as $item)
                            <tr>
                                <td><div class="flex items-center gap-3">@if ($item->book)<img src="{{ $item->book->coverUrl() }}" alt="" class="h-12 w-8 rounded object-cover">@endif<bdi class="font-medium">{{ $item->title }}</bdi></div></td>
                                <td class="whitespace-nowrap">{{ money($item->price) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td class="whitespace-nowrap font-semibold">{{ money($item->line_total) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="border-t border-gray-100 p-5">@include('store.partials.summary', ['subtotal' => (float) $order->subtotal, 'shipping' => (float) $order->shipping])</div>
            </section>
        </div>
        <aside class="grid h-fit gap-4 text-sm">
            <div class="card p-5">
                <h2 class="mb-2 font-bold">{{ __('Customer') }}</h2>
                <p class="font-medium">{{ $order->user->name }}</p>
                <p class="text-gray-500">{{ $order->user->email }}</p>
                @if ($order->user->phone)<p class="text-gray-500"><bdi>{{ $order->user->phone }}</bdi></p>@endif
            </div>
            <div class="card p-5">
                <h2 class="mb-2 font-bold">{{ __('Shipping address') }}</h2>
                <p>{{ $order->ship_recipient }} · <span dir="ltr">{{ $order->ship_phone }}</span></p>
                <p class="text-gray-600">{{ $order->ship_city }}{{ __(', ') }}{{ $order->ship_address }}</p>
                @if ($order->notes)<p class="mt-2 rounded bg-gray-50 p-2 text-gray-600">{{ $order->notes }}</p>@endif
            </div>
            <div class="card p-5">
                <h2 class="mb-2 font-bold">{{ __('Payment') }}</h2>
                <p>{{ $order->payment_method === 'card' ? __('Credit / debit card') : __('Cash on delivery') }} <x-status-badge :status="$order->payment_status" /></p>
                @if ($order->payment_reference)<p class="mt-1 font-mono text-xs text-gray-500"><bdi>•••• {{ $order->card_last4 }} · {{ $order->payment_reference }}</bdi></p>@endif
                @if ($order->paid_at)<p class="mt-1 text-xs text-gray-500">{{ __('Paid on :date', ['date' => $order->paid_at->translatedFormat('j M Y')]) }}</p>@endif
            </div>
        </aside>
    </div>
</x-admin-layout>
