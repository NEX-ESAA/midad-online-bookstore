@php($current = \Melbedran\Multira\Facades\Multira::getCurrentLocale())
@foreach (\Melbedran\Multira\Facades\Multira::getSupportedLocales() as $code => $props)
    @if ($code !== $current)
        <a href="{{ \Melbedran\Multira\Facades\Multira::getLocalizedURL($code) }}" hreflang="{{ $code }}" lang="{{ $code }}"
           {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 rounded-lg px-2 py-1.5 text-sm font-medium hover:bg-ink-50']) }}>
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 100-18 9 9 0 000 18zm0 0c2.5-2.5 3.5-5.5 3.5-9S14.5 5.5 12 3m0 18c-2.5-2.5-3.5-5.5-3.5-9S9.5 5.5 12 3M3.5 9h17M3.5 15h17"/></svg>
            {{ $props['native'] }}
        </a>
    @endif
@endforeach
