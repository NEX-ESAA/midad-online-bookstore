@props(['status'])
@php
    $classes = [
        'processing' => 'bg-amber-100 text-amber-800',
        'shipped' => 'bg-sky-100 text-sky-800',
        'delivered' => 'bg-emerald-100 text-emerald-800',
        'cancelled' => 'bg-red-100 text-red-700',
        'pending' => 'bg-stone-100 text-stone-700',
        'paid' => 'bg-emerald-100 text-emerald-800',
        'refunded' => 'bg-violet-100 text-violet-800',
    ][$status] ?? 'bg-stone-100 text-stone-700';
@endphp
<span {{ $attributes->merge(['class' => "badge $classes"]) }}>{{ __('status.'.$status) }}</span>
