{{-- Order totals box used by cart and checkout. --}}
<dl class="grid gap-2 text-sm">
    <div class="flex justify-between"><dt class="text-stone-600">{{ __('Subtotal') }}</dt><dd class="font-medium">{{ money($subtotal) }}</dd></div>
    <div class="flex justify-between"><dt class="text-stone-600">{{ __('Shipping') }}</dt><dd class="font-medium">{{ $shipping > 0 ? money($shipping) : __('Free') }}</dd></div>
    @if ($shipping > 0)
        <p class="rounded-lg bg-gold-50 px-3 py-2 text-xs text-gold-700">{{ __('Add :amount more for free shipping.', ['amount' => money(config('midad.free_shipping_from') - $subtotal)]) }}</p>
    @endif
    <div class="mt-1 flex justify-between border-t border-stone-200 pt-3 text-base"><dt class="font-bold">{{ __('Total') }}</dt><dd class="font-bold text-ink-800">{{ money($subtotal + $shipping) }}</dd></div>
</dl>
