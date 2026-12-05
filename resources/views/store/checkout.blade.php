<x-app-layout :title="__('Checkout')">
    <h1 class="mb-6 text-2xl font-bold text-ink-900">{{ __('Checkout') }}</h1>
    <form method="POST" action="{{ route('checkout.store') }}" class="grid gap-6 lg:grid-cols-[1fr_360px]"
          x-data="{ address: '{{ old('address_id', $addresses->firstWhere('is_default', true)?->id ?? ($addresses->first()?->id ?? 'new')) }}', method: '{{ old('payment_method', 'cod') }}' }">
        @csrf
        <div class="grid gap-6">
            <section class="card p-5">
                <h2 class="mb-4 text-lg font-bold">1. {{ __('Shipping address') }}</h2>
                <div class="grid gap-3">
                    @foreach ($addresses as $address)
                        <label class="flex cursor-pointer items-start gap-3 rounded-xl border p-4" :class="address == '{{ $address->id }}' ? 'border-ink-500 bg-ink-50' : 'border-stone-200'">
                            <input type="radio" name="address_id" value="{{ $address->id }}" x-model="address" class="mt-1 text-ink-700 focus:ring-ink-500">
                            <span class="text-sm">
                                <span class="font-semibold">{{ $address->label ?: __('Address') }}</span> — {{ $address->recipient }} · <span dir="ltr">{{ $address->phone }}</span><br>
                                <span class="text-stone-600">{{ $address->oneLine() }}</span>
                            </span>
                        </label>
                    @endforeach
                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border p-4" :class="address == 'new' ? 'border-ink-500 bg-ink-50' : 'border-stone-200'">
                        <input type="radio" value="new" x-model="address" class="text-ink-700 focus:ring-ink-500">
                        <span class="text-sm font-semibold">{{ __('Use a new address') }}</span>
                    </label>
                    <div x-show="address == 'new'" x-cloak class="grid gap-3 sm:grid-cols-2">
                        <div><label class="label" for="recipient">{{ __('Recipient name') }}</label><input id="recipient" name="recipient" value="{{ old('recipient', auth()->user()->name) }}" class="input" :disabled="address != 'new'"><x-input-error :messages="$errors->get('recipient')" class="mt-1" /></div>
                        <div><label class="label" for="phone">{{ __('Phone') }}</label><input id="phone" name="phone" value="{{ old('phone', auth()->user()->phone) }}" class="input" dir="ltr" :disabled="address != 'new'"><x-input-error :messages="$errors->get('phone')" class="mt-1" /></div>
                        <div><label class="label" for="city">{{ __('City') }}</label><input id="city" name="city" value="{{ old('city') }}" class="input" :disabled="address != 'new'"><x-input-error :messages="$errors->get('city')" class="mt-1" /></div>
                        <div><label class="label" for="street">{{ __('Street and building') }}</label><input id="street" name="street" value="{{ old('street') }}" class="input" :disabled="address != 'new'"><x-input-error :messages="$errors->get('street')" class="mt-1" /></div>
                        <label class="flex items-center gap-2 text-sm sm:col-span-2"><input type="checkbox" name="save_address" value="1" checked class="rounded text-ink-700" :disabled="address != 'new'"> {{ __('Save this address to my account') }}</label>
                    </div>
                </div>
            </section>

            <section class="card p-5">
                <h2 class="mb-4 text-lg font-bold">2. {{ __('Payment method') }}</h2>
                <div class="grid gap-3 sm:grid-cols-2">
                    <label class="flex cursor-pointer items-start gap-3 rounded-xl border p-4" :class="method == 'cod' ? 'border-ink-500 bg-ink-50' : 'border-stone-200'">
                        <input type="radio" name="payment_method" value="cod" x-model="method" class="mt-1 text-ink-700 focus:ring-ink-500">
                        <span><span class="block font-semibold">{{ __('Cash on delivery') }}</span><span class="text-sm text-stone-600">{{ __('Pay the courier when your books arrive.') }}</span></span>
                    </label>
                    <label class="flex cursor-pointer items-start gap-3 rounded-xl border p-4" :class="method == 'card' ? 'border-ink-500 bg-ink-50' : 'border-stone-200'">
                        <input type="radio" name="payment_method" value="card" x-model="method" class="mt-1 text-ink-700 focus:ring-ink-500">
                        <span><span class="block font-semibold">{{ __('Credit / debit card') }}</span><span class="text-sm text-stone-600">{{ __('Visa or Mastercard. Demo mode: no real charge.') }}</span></span>
                    </label>
                </div>
                <x-input-error :messages="$errors->get('payment_method')" class="mt-2" />
                <label for="notes" class="label mt-4">{{ __('Order notes (optional)') }}</label>
                <textarea id="notes" name="notes" rows="2" maxlength="500" class="input">{{ old('notes') }}</textarea>
            </section>
        </div>

        <aside class="card h-fit p-5">
            <h2 class="mb-4 font-bold">{{ __('Your order') }}</h2>
            <ul class="mb-4 grid gap-3">
                @foreach ($lines as $line)
                    <li class="flex items-center gap-3 text-sm">
                        <img src="{{ $line->book->coverUrl() }}" alt="" class="h-14 w-10 rounded object-cover">
                        <span class="min-w-0 flex-1"><span class="line-clamp-1 font-medium">{{ $line->book->title }}</span><span class="text-stone-500">× {{ $line->quantity }}</span></span>
                        <span class="font-medium">{{ money($line->line_total) }}</span>
                    </li>
                @endforeach
            </ul>
            @include('store.partials.summary')
            <button class="btn-primary mt-5 w-full" x-text="method == 'card' ? '{{ __('Continue to payment') }}' : '{{ __('Place order') }}'">{{ __('Place order') }}</button>
        </aside>
    </form>
</x-app-layout>
