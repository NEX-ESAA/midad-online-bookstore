<x-admin-layout :title="__('Dashboard')">
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            [__('Total sales'), money($stats['revenue']), __('This month: :amount', ['amount' => money($stats['revenue_month'])]), 'bg-emerald-50 text-emerald-700'],
            [__('Orders'), number_format($stats['orders']), __(':count processing', ['count' => $statusCounts['processing'] ?? 0]), 'bg-sky-50 text-sky-700'],
            [__('Customers'), number_format($stats['customers']), __(':count books in catalog', ['count' => $stats['books']]), 'bg-violet-50 text-violet-700'],
            [__('Low stock'), number_format($stats['low_stock']), __(':count reviews awaiting approval', ['count' => $stats['pending_reviews']]), 'bg-amber-50 text-amber-700'],
        ] as [$label, $value, $hint, $tone])
            <div class="card p-5">
                <p class="text-sm text-stone-500">{{ $label }}</p>
                <p class="mt-2 text-2xl font-bold text-ink-900">{{ $value }}</p>
                <p class="mt-2 inline-block rounded-md px-2 py-0.5 text-xs font-medium {{ $tone }}">{{ $hint }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <section class="card p-5 xl:col-span-2">
            <h2 class="mb-4 font-bold">{{ __('Sales in the last 14 days') }}</h2>
            @php($max = max(1, $chart->max('revenue')))
            <div class="flex h-56 items-end gap-1.5" role="img" aria-label="{{ __('Sales in the last 14 days') }}">
                @foreach ($chart as $day)
                    <div class="group relative flex h-full flex-1 flex-col justify-end">
                        <div class="rounded-t-md bg-ink-600 transition group-hover:bg-gold-400" style="height: {{ max(2, round($day['revenue'] / $max * 100)) }}%"></div>
                        <span class="pointer-events-none absolute -top-8 start-1/2 z-10 hidden -translate-x-1/2 whitespace-nowrap rounded bg-ink-950 px-2 py-1 text-xs text-white group-hover:block rtl:translate-x-1/2">{{ money($day['revenue']) }} · {{ $day['orders'] }}</span>
                    </div>
                @endforeach
            </div>
            <div class="mt-2 flex gap-1.5 text-center text-[10px] text-stone-500">
                @foreach ($chart as $day)
                    <span class="flex-1">{{ \Illuminate\Support\Carbon::parse($day['day'])->format('d/m') }}</span>
                @endforeach
            </div>
        </section>

        <section class="card p-5">
            <h2 class="mb-4 font-bold">{{ __('Orders by status') }}</h2>
            @php($total = max(1, $statusCounts->sum()))
            <ul class="grid gap-3">
                @foreach (\App\Models\Order::STATUSES as $status)
                    @php($n = $statusCounts[$status] ?? 0)
                    <li>
                        <div class="mb-1 flex justify-between text-sm"><a href="{{ route('admin.orders.index', ['status' => $status]) }}" class="hover:underline"><x-status-badge :status="$status" /></a><span class="font-semibold">{{ $n }}</span></div>
                        <div class="h-2 overflow-hidden rounded-full bg-stone-100"><div class="h-full rounded-full {{ ['processing' => 'bg-amber-400', 'shipped' => 'bg-sky-500', 'delivered' => 'bg-emerald-500', 'cancelled' => 'bg-red-400'][$status] }}" style="width: {{ round($n / $total * 100) }}%"></div></div>
                    </li>
                @endforeach
            </ul>
            <h3 class="mb-2 mt-6 font-semibold">{{ __('Top sellers') }}</h3>
            <ol class="grid gap-2 text-sm">
                @foreach ($topBooks as $book)
                    <li class="flex justify-between gap-2"><span class="truncate"><bdi>{{ $book->title }}</bdi></span><span class="shrink-0 text-stone-500">{{ trans_choice(':count copy|:count copies', $book->sales_count) }}</span></li>
                @endforeach
            </ol>
        </section>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <section class="card overflow-hidden">
            <div class="flex items-center justify-between p-5 pb-3"><h2 class="font-bold">{{ __('Latest orders') }}</h2><a href="{{ route('admin.orders.index') }}" class="text-sm text-ink-600 hover:underline">{{ __('View all') }}</a></div>
            <div class="overflow-x-auto">
                <table class="table-base">
                    <thead><tr><th>{{ __('Order') }}</th><th>{{ __('Customer') }}</th><th>{{ __('Total') }}</th><th>{{ __('Status') }}</th></tr></thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach ($latestOrders as $order)
                            <tr class="hover:bg-stone-50">
                                <td><a href="{{ route('admin.orders.show', $order) }}" class="font-mono font-semibold text-ink-700 hover:underline">{{ $order->number }}</a></td>
                                <td>{{ $order->user->name }}</td>
                                <td class="whitespace-nowrap">{{ money($order->total) }}</td>
                                <td><x-status-badge :status="$order->status" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
        <section class="card overflow-hidden">
            <div class="flex items-center justify-between p-5 pb-3"><h2 class="font-bold">{{ __('Low stock alerts') }}</h2><a href="{{ route('admin.inventory.index') }}" class="text-sm text-ink-600 hover:underline">{{ __('Manage inventory') }}</a></div>
            @if ($lowStock->isEmpty())
                <p class="p-5 text-sm text-stone-500">{{ __('All books are well stocked.') }}</p>
            @else
                <ul class="divide-y divide-stone-100">
                    @foreach ($lowStock as $book)
                        <li class="flex items-center gap-3 px-5 py-3">
                            <img src="{{ $book->coverUrl() }}" alt="" class="h-12 w-8 rounded object-cover">
                            <span class="min-w-0 flex-1 truncate text-sm font-medium"><bdi>{{ $book->title }}</bdi></span>
                            <span @class(['badge', 'bg-red-100 text-red-700' => $book->stock === 0, 'bg-amber-100 text-amber-800' => $book->stock > 0])>{{ $book->stock === 0 ? __('Out of stock') : __(':count left', ['count' => $book->stock]) }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
</x-admin-layout>
