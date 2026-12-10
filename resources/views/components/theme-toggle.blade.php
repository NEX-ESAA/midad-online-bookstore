{{-- Light / dark (burgundy) switch. The choice is saved in the browser. --}}
<button type="button" x-data="{ dark: document.documentElement.classList.contains('dark') }"
        @click="dark = !dark; document.documentElement.classList.toggle('dark', dark); localStorage.setItem('theme', dark ? 'dark' : 'light'); window.dispatchEvent(new Event('theme-changed'))"
        :aria-label="dark ? @js(__('Light mode')) : @js(__('Dark mode'))" :title="dark ? @js(__('Light mode')) : @js(__('Dark mode'))"
        {{ $attributes->merge(['class' => 'grid h-10 w-10 shrink-0 place-items-center rounded-full border border-gray-200 text-gray-600 transition hover:bg-gray-100']) }}>
    <svg x-show="!dark" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.8A9 9 0 1111.2 3a7 7 0 009.8 9.8z"/></svg>
    <svg x-show="dark" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4l1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4m11.4-11.4l1.4-1.4"/></svg>
</button>
