<x-app-layout :title="__('My addresses')">
    @include('store.partials.account-nav')
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-ink-900">{{ __('My addresses') }}</h1>
        <a href="{{ route('addresses.create') }}" class="btn-primary">{{ __('Add address') }}</a>
    </div>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($addresses as $address)
            <div class="card flex flex-col gap-2 p-5">
                <div class="flex items-center justify-between">
                    <h2 class="font-semibold">{{ $address->label ?: __('Address') }}</h2>
                    @if ($address->is_default)<span class="badge bg-ink-100 text-ink-800">{{ __('Default') }}</span>@endif
                </div>
                <p class="text-sm">{{ $address->recipient }} · <span dir="ltr">{{ $address->phone }}</span></p>
                <p class="text-sm text-stone-600">{{ $address->oneLine() }}</p>
                <div class="mt-auto flex gap-3 pt-2 text-sm">
                    <a href="{{ route('addresses.edit', $address) }}" class="font-medium text-ink-700 hover:underline">{{ __('Edit') }}</a>
                    <form method="POST" action="{{ route('addresses.destroy', $address) }}" onsubmit="return confirm('{{ __('Delete this address?') }}')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline">{{ __('Delete') }}</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="card p-8 text-center text-stone-500 sm:col-span-2 lg:col-span-3">{{ __('No saved addresses yet.') }}</div>
        @endforelse
    </div>
</x-app-layout>
