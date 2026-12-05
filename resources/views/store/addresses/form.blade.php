<x-app-layout :title="$address->exists ? __('Edit address') : __('Add address')">
    @include('store.partials.account-nav')
    <h1 class="mb-6 text-2xl font-bold text-ink-900">{{ $address->exists ? __('Edit address') : __('Add address') }}</h1>
    <form method="POST" action="{{ $address->exists ? route('addresses.update', $address) : route('addresses.store') }}" class="card grid max-w-2xl gap-4 p-6 sm:grid-cols-2">
        @csrf
        @if ($address->exists) @method('PUT') @endif
        @foreach ([['label', __('Label (e.g. Home, Work)'), false], ['recipient', __('Recipient name'), true], ['phone', __('Phone'), true], ['city', __('City'), true], ['district', __('District'), false], ['street', __('Street and building'), true]] as [$field, $label, $required])
            <div>
                <label for="{{ $field }}" class="label">{{ $label }}@if ($required) <span class="text-red-500">*</span>@endif</label>
                <input id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $address->$field) }}" class="input" @required($required) @if ($field === 'phone') dir="ltr" @endif>
                <x-input-error :messages="$errors->get($field)" class="mt-1" />
            </div>
        @endforeach
        <label class="flex items-center gap-2 text-sm sm:col-span-2">
            <input type="checkbox" name="is_default" value="1" @checked(old('is_default', $address->is_default)) class="rounded text-ink-700"> {{ __('Use as my default address') }}
        </label>
        <div class="flex gap-2 sm:col-span-2">
            <button class="btn-primary">{{ __('Save') }}</button>
            <a href="{{ route('addresses.index') }}" class="btn-outline">{{ __('Cancel') }}</a>
        </div>
    </form>
</x-app-layout>
