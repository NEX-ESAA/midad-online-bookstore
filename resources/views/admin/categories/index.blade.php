<x-admin-layout :title="__('Categories')">
    <div class="mb-4 flex justify-end">@can('categories.create')<a href="{{ route('admin.categories.create') }}" class="btn-primary">{{ __('Add category') }}</a>@endcan</div>
    <div class="card overflow-x-auto">
        <table class="table-base">
            <thead><tr><th>{{ __('Category') }}</th><th>{{ __('English name') }}</th><th>{{ __('Books') }}</th><th>{{ __('Order') }}</th><th>{{ __('Status') }}</th><th></th></tr></thead>
            <tbody class="divide-y divide-stone-100">
                @foreach ($categories as $category)
                    <tr class="hover:bg-stone-50">
                        <td><div class="flex items-center gap-3"><span class="grid h-10 w-10 place-items-center rounded-xl" style="background-color: {{ $category->color }}1a"><img src="{{ $category->iconUrl() }}" alt="" class="h-6 w-6"></span><span class="font-semibold">{{ $category->name }}</span></div></td>
                        <td>{{ $category->getTranslation('name', 'en') }}</td>
                        <td>{{ $category->books_count }}</td>
                        <td>{{ $category->sort_order }}</td>
                        <td>@if ($category->is_active)<span class="badge bg-emerald-100 text-emerald-800">{{ __('Visible') }}</span>@else<span class="badge bg-stone-200 text-stone-700">{{ __('Hidden') }}</span>@endif</td>
                        <td class="whitespace-nowrap">
                            <div class="flex gap-2">
                                @can('categories.update')<a href="{{ route('admin.categories.edit', $category) }}" class="btn-outline btn-sm">{{ __('Edit') }}</a>@endcan
                                @can('categories.delete')
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('{{ __('Delete this category?') }}')">@csrf @method('DELETE')<button class="btn-sm btn border border-red-200 bg-white text-red-600 hover:bg-red-50">{{ __('Delete') }}</button></form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-admin-layout>
