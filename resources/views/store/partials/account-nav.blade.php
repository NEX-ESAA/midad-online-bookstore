<nav class="mb-6 flex gap-2 overflow-x-auto border-b border-stone-200 text-sm" aria-label="{{ __('Account') }}">
    @foreach ([['orders.index', 'orders.*', __('My orders')], ['wishlist.index', 'wishlist.*', __('Wishlist')], ['addresses.index', 'addresses.*', __('My addresses')], ['profile.edit', 'profile.*', __('Profile')]] as [$route, $pattern, $label])
        <a href="{{ route($route) }}" @class(['whitespace-nowrap border-b-2 px-3 py-2.5 font-medium', 'border-gold-400 text-ink-900' => request()->routeIs($pattern), 'border-transparent text-stone-500 hover:text-ink-800' => ! request()->routeIs($pattern)])>{{ $label }}</a>
    @endforeach
</nav>
