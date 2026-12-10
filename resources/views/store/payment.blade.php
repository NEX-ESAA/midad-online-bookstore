<x-app-layout :title="__('Card payment')">
    <div class="mx-auto max-w-lg">
        <h1 class="mb-2 text-2xl font-bold text-ink-900">{{ __('Card payment') }}</h1>
        <p class="mb-6 text-sm text-stone-600">{{ __('Order :number', ['number' => $order->number]) }} · {{ __('Total') }}: <strong>{{ money($order->total) }}</strong></p>

        <div class="mb-4 rounded-xl border border-sky-200 bg-sky-50 p-4 text-sm text-sky-900">
            <p class="font-semibold">{{ __('Demo payment mode') }}</p>
            <p class="mt-1">{{ __('No real money is charged. Use the test card 4242 4242 4242 4242 with any future expiry date and any 3-digit CVC. The card 4000 0000 0000 0002 is always declined.') }}</p>
        </div>

        <form method="POST" action="{{ route('payments.store', $order) }}" class="card grid gap-4 p-6"
              x-data="{ number: '{{ old('card_number') }}', format(v) { return v.replace(/\D/g, '').slice(0, 16).replace(/(.{4})/g, '$1 ').trim() } }">
            @csrf
            <div class="flex h-36 flex-col justify-between rounded-xl bg-gradient-to-br from-ink-800 to-ink-950 p-5 text-white shadow-lg" dir="ltr">
                <div class="flex items-center justify-between"><span class="text-sm opacity-80">Antika Pay</span><span class="h-7 w-10 rounded bg-gold-300/80"></span></div>
                <div class="font-mono text-xl tracking-widest" x-text="number ? format(number) : '•••• •••• •••• ••••'"></div>
            </div>
            <div><label class="label" for="card_name">{{ __('Name on card') }}</label><input id="card_name" name="card_name" value="{{ old('card_name', auth()->user()->name) }}" class="input" required autocomplete="cc-name"><x-input-error :messages="$errors->get('card_name')" class="mt-1" /></div>
            <div><label class="label" for="card_number">{{ __('Card number') }}</label><input id="card_number" name="card_number" x-model="number" @input="number = format($event.target.value)" class="input font-mono" dir="ltr" inputmode="numeric" autocomplete="cc-number" placeholder="4242 4242 4242 4242" required><x-input-error :messages="$errors->get('card_number')" class="mt-1" /></div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="label" for="card_expiry">{{ __('Expiry (MM/YY)') }}</label><input id="card_expiry" name="card_expiry" value="{{ old('card_expiry') }}" class="input" dir="ltr" placeholder="12/28" autocomplete="cc-exp" required><x-input-error :messages="$errors->get('card_expiry')" class="mt-1" /></div>
                <div><label class="label" for="card_cvc">{{ __('CVC') }}</label><input id="card_cvc" name="card_cvc" class="input" dir="ltr" inputmode="numeric" maxlength="4" placeholder="123" autocomplete="cc-csc" required><x-input-error :messages="$errors->get('card_cvc')" class="mt-1" /></div>
            </div>
            <button class="btn-primary w-full py-3">{{ __('Pay :amount', ['amount' => money($order->total)]) }}</button>
            <a href="{{ route('orders.show', $order) }}" class="text-center text-sm text-stone-500 hover:underline">{{ __('Pay later') }}</a>
        </form>
    </div>
</x-app-layout>
