<x-admin-layout :title="__('Customers')">
    <div class="mb-4 flex flex-wrap items-center gap-3">
        <form method="GET" class="flex gap-2"><input name="q" value="{{ request('q') }}" class="input" placeholder="{{ __('Name or email') }}" aria-label="{{ __('Search') }}"><button class="btn-outline">{{ __('Search') }}</button></form>
        @can('roles.update')<a href="{{ route('role-permession.users.index') }}" class="btn-outline ms-auto">{{ __('Assign roles') }}</a>@endcan
    </div>
    <div class="card overflow-x-auto">
        <table class="table-base">
            <thead><tr><th>{{ __('Name') }}</th><th>{{ __('Email') }}</th><th>{{ __('Role') }}</th><th>{{ __('Orders') }}</th><th>{{ __('Spent') }}</th><th>{{ __('Joined') }}</th><th>{{ __('Status') }}</th><th></th></tr></thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($users as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="font-medium">{{ $user->name }}</td>
                        <td ><bdi>{{ $user->email }}</bdi></td>
                        <td>
                            @if ($user->super_admin)<span class="badge bg-brand-500 text-white">{{ __('Super admin') }}</span>
                            @else
                                @forelse ($user->roles as $role)<span class="badge bg-brand-50 text-brand-500">{{ $role->name }}</span>@empty<span class="text-gray-400">{{ __('Customer') }}</span>@endforelse
                            @endif
                        </td>
                        <td>{{ $user->orders_count }}</td>
                        <td class="whitespace-nowrap">{{ money($user->spent ?? 0) }}</td>
                        <td class="whitespace-nowrap">{{ $user->created_at->translatedFormat('j M Y') }}</td>
                        <td>@if ($user->is_active)<span class="badge bg-emerald-100 text-emerald-800">{{ __('Active') }}</span>@else<span class="badge bg-red-100 text-red-700">{{ __('Deactivated') }}</span>@endif</td>
                        <td>
                            @can('customers.update')
                                @unless ($user->super_admin || $user->is(auth()->user()))
                                    <form method="POST" action="{{ route('admin.customers.toggle', $user) }}">@csrf @method('PATCH')<button class="btn-outline btn-sm">{{ $user->is_active ? __('Deactivate') : __('Activate') }}</button></form>
                                @endunless
                            @endcan
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $users->links() }}</div>
</x-admin-layout>
