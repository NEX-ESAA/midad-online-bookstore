<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-ink-800 border border-transparent rounded-lg font-semibold text-sm text-white hover:bg-ink-700 focus:bg-ink-700 active:bg-ink-900 focus:outline-none focus:ring-2 focus:ring-ink-500 focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
