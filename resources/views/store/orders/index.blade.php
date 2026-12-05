<x-app-layout :title="__('My orders')">
    @include('store.partials.account-nav')
    <h1 class="mb-6 text-2xl font-bold text-ink-900">{{ __('My orders') }}</h1>
    @if ($orders->isEmpty())
        <div class="card flex flex-col items-center gap-4 p-12 text-center">
            <h2 class="text-lg font-semibold">{{ __('You have no orders yet.') }}</h2>
            <a href="{{ route('books.index') }}" class="btn-primary">{{ __('Start shopping') }}</a>
        </div>
    @else
        <div class="card overflow-x-auto">
            <table class="table-base">
                <thead><tr><th>{{ __('Order') }}</th><th>{{ __('Date') }}</th><th>{{ __('Items') }}</th><th>{{ __('Total') }}</th><th>{{ __('Status') }}</th><th>{{ __('Payment') }}</th><th></th></tr></thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach ($orders as $order)
                        <tr class="hover:bg-stone-50">
                            <td class="font-mono font-semibold" dir="ltr" style="text-align: start">{{ $order->number }}</td>
                            <td class="whitespace-nowrap">{{ $order->created_at->translatedFormat('j M Y') }}</td>
                            <td>{{ $order->items_count }}</td>
                            <td class="whitespace-nowrap font-semibold">{{ money($order->total) }}</td>
                            <td><x-status-badge :status="$order->status" /></td>
                            <td><x-status-badge :status="$order->payment_status" /></td>
                            <td><a href="{{ route('orders.show', $order) }}" class="btn-outline btn-sm">{{ __('Details') }}</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $orders->links() }}</div>
    @endif
</x-app-layout>
