@props(['light' => false])
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2']) }}>
    <img src="{{ asset('images/brand/mark.svg') }}" alt="" class="h-9 w-9 dark:hidden"><img src="{{ asset('images/brand/mark-dark.svg') }}" alt="" class="h-9 w-9 hidden dark:block">
    <span class="leading-none">
        <span @class(['block text-2xl font-bold', 'text-white' => $light, 'text-ink-900' => ! $light])>{{ __('Antika') }}</span>
        <span @class(['block text-[11px] font-medium', 'text-ink-200' => $light, 'text-stone-500' => ! $light])>{{ __('Books for readers and researchers') }}</span>
    </span>
</span>
