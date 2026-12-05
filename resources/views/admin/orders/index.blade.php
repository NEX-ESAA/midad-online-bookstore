<x-admin-layout :title="__('Orders')">
    <div class="mb-4 flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.orders.index') }}" @class(['btn-sm btn', 'bg-ink-800 text-white' => ! request('status'), 'border border-stone-200 bg-white text-stone-700' => request('status')])>{{ __('All') }} <span class="badge bg-white/20">{{ $statusCounts->sum() }}</span></a>
        @foreach (\App\Models\Order::STATUSES as $status)
            <a href="{{ route('admin.orders.index', ['status' => $status]) }}" @class(['btn-sm btn', 'bg-ink-800 text-white' => request('status') === $status, 'border border-stone-200 bg-white text-stone-700' => request('status') !== $status])>{{ __('status.'.$status) }} <span class="badge bg-black/5">{{ $statusCounts[$status] ?? 0 }}</span></a>
        @endforeach
        <form method="GET" class="ms-auto flex gap-2">
            @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
            <input name="q" value="{{ request('q') }}" class="input" placeholder="{{ __('Order number or name') }}" aria-label="{{ __('Search') }}"><button class="btn-outline">{{ __('Search') }}</button>
        </form>
    </div>
    <div class="card overflow-x-auto">
        <table class="table-base">
            <thead><tr><th>{{ __('Order') }}</th><th>{{ __('Customer') }}</th><th>{{ __('Date') }}</th><th>{{ __('Items') }}</th><th>{{ __('Total') }}</th><th>{{ __('Payment') }}</th><th>{{ __('Status') }}</th><th></th></tr></thead>
            <tbody class="divide-y divide-stone-100">
                @forelse ($orders as $order)
                    <tr class="hover:bg-stone-50">
                        <td class="font-mono font-semibold">{{ $order->number }}</td>
                        <td><p>{{ $order->user->name }}</p><p class="text-xs text-stone-500">{{ $order->ship_city }}</p></td>
                        <td class="whitespace-nowrap">{{ $order->created_at->translatedFormat('j M Y') }}</td>
                        <td>{{ $order->items_count }}</td>
                        <td class="whitespace-nowrap font-semibold">{{ money($order->total) }}</td>
                        <td class="whitespace-nowrap"><span class="text-xs text-stone-500">{{ $order->payment_method === 'card' ? __('Card') : __('Cash') }}</span> <x-status-badge :status="$order->payment_status" /></td>
                        <td><x-status-badge :status="$order->status" /></td>
                        <td><a href="{{ route('admin.orders.show', $order) }}" class="btn-outline btn-sm">{{ __('Manage') }}</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="py-10 text-center text-stone-500">{{ __('No orders found.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $orders->links() }}</div>
</x-admin-layout>
