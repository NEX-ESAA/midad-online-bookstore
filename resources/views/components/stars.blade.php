@props(['rating' => 0, 'size' => 'h-4 w-4', 'count' => null])
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1']) }} title="{{ number_format($rating, 1) }} / 5">
    <span class="inline-flex" dir="ltr" aria-hidden="true">
        @for ($i = 1; $i <= 5; $i++)
            <svg class="{{ $size }} {{ $rating >= $i - 0.25 ? 'text-gold-400' : ($rating >= $i - 0.75 ? 'text-gold-300' : 'text-stone-300') }}" viewBox="0 0 20 20" fill="currentColor"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9l-5.2 2.7 1-5.8L1.5 7.7l5.9-.9z"/></svg>
        @endfor
    </span>
    <span class="sr-only">{{ __(':rating out of 5', ['rating' => number_format($rating, 1)]) }}</span>
    @if (! is_null($count))
        <span class="text-xs text-stone-500">({{ $count }})</span>
    @endif
</span>
