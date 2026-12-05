{{-- Dashboard layout follows the TailAdmin eCommerce dashboard (MIT): metrics, monthly sales, target gauge, statistics, recent orders. --}}
<x-admin-layout :title="__('Dashboard')">
    @php
        $currency = __(config('midad.currency'));
        $statusColors = ['processing' => '#f79009', 'shipped' => '#0ba5ec', 'delivered' => '#12b76a', 'cancelled' => '#f04438'];
    @endphp
    <div class="grid grid-cols-12 gap-4 md:gap-6">
        <div class="col-span-12 space-y-6 xl:col-span-7">
            {{-- Metrics --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:gap-6">
                @foreach ($metrics as [$label, $value, $change, $icon])
                    <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6">
                        <div class="grid h-12 w-12 place-items-center rounded-xl bg-gray-100 text-gray-800">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                        </div>
                        <div class="mt-5 flex items-end justify-between gap-2">
                            <div>
                                <span class="text-theme-sm text-gray-500">{{ __($label) }}</span>
                                <h4 class="mt-2 text-title-sm font-bold text-gray-800">{{ $value }}</h4>
                            </div>
                            @if (! is_null($change))
                                <span @class(['inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-theme-sm font-medium', 'bg-green-50 text-green-600' => $change >= 0, 'bg-red-50 text-red-600' => $change < 0]) title="{{ __('Compared with the previous 30 days') }}">
                                    <svg @class(['h-3 w-3', 'rotate-180' => $change < 0]) viewBox="0 0 12 12" fill="currentColor"><path d="M6 1.5l3.5 4H7v5H5v-5H2.5z"/></svg>
                                    <bdi>{{ abs($change) }}%</bdi>
                                </span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Monthly sales --}}
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white px-5 pt-5 sm:px-6 sm:pt-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-800">{{ __('Monthly sales') }}</h3>
                    <span class="text-theme-sm text-gray-500">{{ __('Last 12 months') }}</span>
                </div>
                <div class="-mx-2 mt-2" x-data x-init="MidadCharts.salesBar($el, @js($monthly + ['name' => __('Sales'), 'currency' => $currency]))"></div>
            </div>
        </div>

        {{-- Sales target --}}
        <div class="col-span-12 xl:col-span-5">
            <div class="rounded-2xl border border-gray-200 bg-gray-100">
                <div class="rounded-2xl bg-white px-5 pb-11 pt-5 shadow-theme-sm sm:px-6 sm:pt-6">
                    <h3 class="text-lg font-semibold text-gray-800">{{ __('Sales target') }}</h3>
                    <p class="mt-1 text-theme-sm text-gray-500">{{ __('Goal for the last 30 days') }}</p>
                    <div class="relative mt-6 max-h-[195px]" x-data x-init="MidadCharts.targetRadial($el, @js(['percent' => $target['percent']]))"></div>
                    @if (! is_null($target['change']))
                        <div class="mt-2 text-center">
                            <span @class(['inline-block rounded-full px-3 py-1 text-theme-xs font-medium', 'bg-green-50 text-green-600' => $target['change'] >= 0, 'bg-red-50 text-red-600' => $target['change'] < 0])>
                                <bdi>{{ $target['change'] >= 0 ? '+' : '−' }}{{ abs($target['change']) }}%</bdi>
                            </span>
                        </div>
                    @endif
                    <p class="mx-auto mt-6 max-w-[380px] text-center text-theme-sm text-gray-500">
                        {{ __('You earned :amount in the last 30 days, :percent% of the goal.', ['amount' => money($target['revenue']), 'percent' => $target['percent']]) }}
                    </p>
                </div>
                <div class="flex items-center justify-center gap-4 px-4 py-3.5 sm:gap-6 sm:py-5">
                    @foreach ([[__('Target'), $target['goal']], [__('Revenue'), $target['revenue']], [__('Today'), $target['today']]] as $k => [$label, $amount])
                        @if ($k)<div class="h-7 w-px bg-gray-200"></div>@endif
                        <div class="text-center">
                            <p class="mb-1 text-theme-xs text-gray-500 sm:text-theme-sm">{{ $label }}</p>
                            <p class="whitespace-nowrap text-theme-sm font-semibold text-gray-800 sm:text-base">{{ money($amount) }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Statistics --}}
        <div class="col-span-12">
            <div class="rounded-2xl border border-gray-200 bg-white px-5 pb-5 pt-5 sm:px-6 sm:pt-6">
                <div class="mb-4 flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">{{ __('Statistics') }}</h3>
                        <p class="mt-1 text-theme-sm text-gray-500">{{ __('Daily sales and orders over the last 30 days') }}</p>
                    </div>
                    <div class="flex flex-wrap gap-3 text-theme-sm">
                        @foreach ([[__('All-time sales'), money($totals['revenue'])], [__('Books in catalog'), number_format($totals['books'])], [__('Reviews awaiting approval'), number_format($totals['pending_reviews'])]] as [$l, $v])
                            <div class="rounded-lg bg-gray-50 px-3 py-2"><span class="text-gray-500">{{ $l }}:</span> <span class="font-semibold text-gray-800">{{ $v }}</span></div>
                        @endforeach
                    </div>
                </div>
                <div x-data x-init="MidadCharts.statsArea($el, @js($daily + ['names' => [__('Sales'), __('Orders')], 'currency' => $currency]))"></div>
            </div>
        </div>

        {{-- Recent orders --}}
        <div class="col-span-12 xl:col-span-7">
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white px-4 pb-3 pt-4 sm:px-6">
                <div class="mb-4 flex items-center justify-between gap-2">
                    <h3 class="text-lg font-semibold text-gray-800">{{ __('Latest orders') }}</h3>
                    <a href="{{ route('admin.orders.index') }}" class="btn-outline btn-sm">{{ __('View all') }}</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="table-base">
                        <thead><tr><th>{{ __('Order') }}</th><th>{{ __('Customer') }}</th><th>{{ __('Total') }}</th><th>{{ __('Status') }}</th></tr></thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($latestOrders as $order)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.orders.show', $order) }}" class="flex items-center gap-3">
                                            @if ($book = $order->items->first()?->book)
                                                <img src="{{ $book->coverUrl() }}" alt="" class="h-[50px] w-[36px] rounded-md object-cover">
                                            @endif
                                            <span>
                                                <span class="block font-medium text-gray-800 hover:text-brand-500">{{ $order->number }}</span>
                                                <span class="block text-theme-xs text-gray-500">{{ trans_choice(':count book|:count books', $order->items->sum('quantity')) }}</span>
                                            </span>
                                        </a>
                                    </td>
                                    <td>{{ $order->user->name }}<span class="block text-theme-xs text-gray-500">{{ $order->ship_city }}</span></td>
                                    <td class="whitespace-nowrap">{{ money($order->total) }}</td>
                                    <td><x-status-badge :status="$order->status" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Orders by status --}}
        <div class="col-span-12 xl:col-span-5">
            <div class="h-full rounded-2xl border border-gray-200 bg-white p-5 sm:p-6">
                <h3 class="text-lg font-semibold text-gray-800">{{ __('Orders by status') }}</h3>
                <p class="mt-1 text-theme-sm text-gray-500">{{ __('All orders since the store opened') }}</p>
                <div class="mt-4" x-data x-init="MidadCharts.statusDonut($el, @js([
                    'labels' => collect(\App\Models\Order::STATUSES)->map(fn ($s) => __('status.'.$s))->all(),
                    'values' => collect(\App\Models\Order::STATUSES)->map(fn ($s) => (int) ($statusCounts[$s] ?? 0))->all(),
                    'colors' => array_values($statusColors),
                    'total' => $statusCounts->sum(),
                    'totalLabel' => __('Orders'),
                ]))"></div>
            </div>
        </div>

        {{-- Top sellers --}}
        <div class="col-span-12 xl:col-span-6">
            <div class="h-full rounded-2xl border border-gray-200 bg-white p-5 sm:p-6">
                <h3 class="mb-5 text-lg font-semibold text-gray-800">{{ __('Top sellers') }}</h3>
                @php($maxSold = max(1, $topBooks->max('sales_count')))
                <ul class="grid gap-5">
                    @foreach ($topBooks as $book)
                        <li class="flex items-center gap-3">
                            <img src="{{ $book->coverUrl() }}" alt="" class="h-[50px] w-[36px] rounded-md object-cover">
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="truncate text-theme-sm font-semibold text-gray-800"><bdi>{{ $book->title }}</bdi></p>
                                    <span class="shrink-0 text-theme-sm text-gray-500">{{ trans_choice(':count copy|:count copies', $book->sales_count) }}</span>
                                </div>
                                <p class="text-theme-xs text-gray-500">{{ $book->category->label() }}</p>
                                <div class="mt-1.5 h-2 rounded-full bg-gray-100"><div class="h-2 rounded-full bg-brand-500" style="width: {{ round($book->sales_count / $maxSold * 100) }}%"></div></div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- Low stock --}}
        <div class="col-span-12 xl:col-span-6">
            <div class="h-full rounded-2xl border border-gray-200 bg-white p-5 sm:p-6">
                <div class="mb-5 flex items-center justify-between gap-2">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">{{ __('Low stock alerts') }}</h3>
                        <p class="mt-1 text-theme-sm text-gray-500">{{ trans_choice(':count books are at or below their low-stock alert level. Restock them soon.', $totals['low_stock']) }}</p>
                    </div>
                    <a href="{{ route('admin.inventory.index') }}" class="btn-outline btn-sm shrink-0">{{ __('Manage inventory') }}</a>
                </div>
                @if ($lowStock->isEmpty())
                    <p class="text-theme-sm text-gray-500">{{ __('All books are well stocked.') }}</p>
                @else
                    <ul class="divide-y divide-gray-100">
                        @foreach ($lowStock as $book)
                            <li class="flex items-center gap-3 py-3">
                                <img src="{{ $book->coverUrl() }}" alt="" class="h-[50px] w-[36px] rounded-md object-cover">
                                <span class="min-w-0 flex-1 truncate text-theme-sm font-medium text-gray-800"><bdi>{{ $book->title }}</bdi></span>
                                <span @class(['badge', 'bg-red-50 text-red-600' => $book->stock === 0, 'bg-amber-50 text-amber-700' => $book->stock > 0])>{{ $book->stock === 0 ? __('Out of stock') : __(':count left', ['count' => $book->stock]) }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</x-admin-layout>
