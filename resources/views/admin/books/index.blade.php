<x-admin-layout :title="__('Books')">
    <div class="mb-4 flex flex-wrap items-center gap-3">
        <form method="GET" class="flex flex-1 flex-wrap gap-2">
            <input name="q" value="{{ request('q') }}" class="input max-w-xs" placeholder="{{ __('Title, author, ISBN…') }}" aria-label="{{ __('Search') }}">
            <select name="category" class="input w-auto" aria-label="{{ __('Category') }}">
                <option value="">{{ __('All categories') }}</option>
                @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->label() }}</option>@endforeach
            </select>
            <button class="btn-outline">{{ __('Search') }}</button>
        </form>
        @can('books.create')<a href="{{ route('admin.books.create') }}" class="btn-primary">{{ __('Add book') }}</a>@endcan
    </div>
    <div class="card overflow-x-auto">
        <table class="table-base">
            <thead><tr><th>{{ __('Book') }}</th><th>{{ __('Category') }}</th><th>{{ __('Price') }}</th><th>{{ __('Stock') }}</th><th>{{ __('Sold') }}</th><th>{{ __('Rating') }}</th><th>{{ __('Status') }}</th><th></th></tr></thead>
            <tbody class="divide-y divide-stone-100">
                @forelse ($books as $book)
                    <tr class="hover:bg-stone-50">
                        <td>
                            <div class="flex items-center gap-3">
                                <img src="{{ $book->coverUrl() }}" alt="" class="h-14 w-10 rounded object-cover shadow-sm">
                                <div class="min-w-0">
                                    <p class="max-w-xs truncate font-semibold"><bdi>{{ $book->title }}</bdi></p>
                                    <p class="text-xs text-stone-500"><bdi>{{ $book->author }}</bdi> · <bdi>{{ $book->isbn }}</bdi></p>
                                </div>
                            </div>
                        </td>
                        <td class="whitespace-nowrap">{{ $book->category->label() }}</td>
                        <td class="whitespace-nowrap">{{ money($book->price) }}</td>
                        <td><span @class(['font-semibold', 'text-red-600' => $book->stock === 0, 'text-amber-600' => $book->stock > 0 && $book->isLowStock()])>{{ $book->stock }}</span></td>
                        <td>{{ $book->sales_count }}</td>
                        <td class="whitespace-nowrap">{{ number_format($book->rating_avg, 1) }} <span class="text-stone-400">({{ $book->rating_count }})</span></td>
                        <td>
                            @if ($book->is_active)<span class="badge bg-emerald-100 text-emerald-800">{{ __('Visible') }}</span>@else<span class="badge bg-stone-200 text-stone-700">{{ __('Hidden') }}</span>@endif
                            @if ($book->is_featured)<span class="badge bg-gold-100 text-gold-700">{{ __('Featured') }}</span>@endif
                        </td>
                        <td class="whitespace-nowrap">
                            <div class="flex gap-2">
                                <a href="{{ route('books.show', $book) }}" class="btn-outline btn-sm" target="_blank">{{ __('View') }}</a>
                                @can('books.update')<a href="{{ route('admin.books.edit', $book) }}" class="btn-outline btn-sm">{{ __('Edit') }}</a>@endcan
                                @can('books.delete')
                                    <form method="POST" action="{{ route('admin.books.destroy', $book) }}" onsubmit="return confirm('{{ __('Delete this book?') }}')">@csrf @method('DELETE')<button class="btn-sm btn border border-red-200 bg-white text-red-600 hover:bg-red-50">{{ __('Delete') }}</button></form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="py-10 text-center text-stone-500">{{ __('No books found.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $books->links() }}</div>
</x-admin-layout>
