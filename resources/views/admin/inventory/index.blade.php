<x-admin-layout :title="__('Inventory')">
    <div class="mb-4 flex flex-wrap items-center gap-2">
        @foreach (['low' => [__('Low stock'), $lowCount], 'out' => [__('Out of stock'), $outCount], 'all' => [__('All books'), null]] as $key => [$label, $count])
            <a href="{{ route('admin.inventory.index', ['filter' => $key]) }}" @class(['btn-sm btn', 'bg-ink-800 text-white' => $filter === $key, 'border border-stone-200 bg-white text-stone-700 hover:bg-stone-50' => $filter !== $key])>{{ $label }}@if (! is_null($count)) <span class="badge bg-white/20">{{ $count }}</span>@endif</a>
        @endforeach
        <form method="GET" class="ms-auto flex gap-2"><input type="hidden" name="filter" value="{{ $filter }}"><input name="q" value="{{ request('q') }}" class="input" placeholder="{{ __('Title, author, ISBN…') }}" aria-label="{{ __('Search') }}"><button class="btn-outline">{{ __('Search') }}</button></form>
    </div>
    @if ($filter === 'low' && $lowCount)
        <div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">{{ trans_choice(':count books are at or below their low-stock alert level. Restock them soon.', $lowCount) }}</div>
    @endif
    <div class="card overflow-x-auto">
        <table class="table-base">
            <thead><tr><th>{{ __('Book') }}</th><th>{{ __('Category') }}</th><th>{{ __('Sold') }}</th><th>{{ __('Stock') }}</th><th>{{ __('Alert at') }}</th><th></th></tr></thead>
            <tbody class="divide-y divide-stone-100">
                @forelse ($books as $book)
                    <tr class="hover:bg-stone-50">
                        <td><div class="flex items-center gap-3"><img src="{{ $book->coverUrl() }}" alt="" class="h-12 w-8 rounded object-cover"><span class="max-w-xs truncate font-medium"><bdi>{{ $book->title }}</bdi></span></div></td>
                        <td class="whitespace-nowrap">{{ $book->category->label() }}</td>
                        <td>{{ $book->sales_count }}</td>
                        <td colspan="3">
                            @can('inventory.update')
                                <form method="POST" action="{{ route('admin.inventory.update', $book) }}" class="flex flex-wrap items-center gap-2">
                                    @csrf @method('PATCH')
                                    <input name="stock" type="number" min="0" value="{{ $book->stock }}" class="input w-24 py-1.5 {{ $book->stock === 0 ? 'border-red-300 bg-red-50' : ($book->isLowStock() ? 'border-amber-300 bg-amber-50' : '') }}" aria-label="{{ __('Stock') }}">
                                    <input name="low_stock_threshold" type="number" min="0" value="{{ $book->low_stock_threshold }}" class="input w-20 py-1.5" aria-label="{{ __('Alert at') }}">
                                    <button class="btn-primary btn-sm">{{ __('Update') }}</button>
                                </form>
                            @else
                                {{ $book->stock }} / {{ $book->low_stock_threshold }}
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-10 text-center text-stone-500">{{ __('All books are well stocked.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $books->links() }}</div>
</x-admin-layout>
