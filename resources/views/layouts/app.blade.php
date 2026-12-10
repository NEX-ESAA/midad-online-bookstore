@php($multira = \Melbedran\Multira\Facades\Multira::getFacadeRoot())
<!DOCTYPE html>
<html lang="{{ $multira->getCurrentLocale() }}" dir="{{ $multira->getCurrentLocaleDirection() }}">
<head>
    <meta charset="utf-8">
    <x-theme-script />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title.' | ' : '' }}{{ __('Antika') }} — {{ __('Online bookstore') }}</title>
    <meta name="description" content="{{ __('Antika: Arabic novels and academic books for readers, students and researchers.') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/brand/mark.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper font-sans text-stone-800 antialiased">
<a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:start-2 focus:top-2 focus:z-50 focus:rounded focus:bg-white focus:px-3 focus:py-2">{{ __('Skip to content') }}</a>

<header x-data="{ menu: false }" class="sticky top-0 z-40 border-b border-stone-200 bg-white/95 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center gap-3 px-4 py-3 sm:px-6 lg:gap-6">
        <button @click="menu = !menu" class="rounded-lg p-2 hover:bg-stone-100 lg:hidden" :aria-expanded="menu" aria-label="{{ __('Menu') }}">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
        <a href="{{ route('home') }}" class="shrink-0"><x-logo /></a>

        <form action="{{ route('books.index') }}" method="GET" class="hidden flex-1 md:block" role="search">
            <label for="site-search" class="sr-only">{{ __('Search') }}</label>
            <div class="relative">
                <input id="site-search" name="q" value="{{ request('q') }}" type="search"
                       placeholder="{{ __('Search by title, author, ISBN or topic…') }}"
                       class="input rounded-full border-stone-200 bg-stone-50 py-2.5 pe-12 ps-4">
                <button class="absolute inset-y-1 end-1 rounded-full bg-ink-800 px-3 text-white hover:bg-ink-700" aria-label="{{ __('Search') }}">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" d="M21 21l-4.3-4.3M10.5 18a7.5 7.5 0 110-15 7.5 7.5 0 010 15z"/></svg>
                </button>
            </div>
        </form>

        <nav class="ms-auto flex items-center gap-1 sm:gap-2" aria-label="{{ __('Account') }}">
            <x-theme-toggle />
            <x-lang-switch class="hidden sm:inline-flex" />
            @auth
                <a href="{{ route('wishlist.index') }}" class="relative rounded-lg p-2 hover:bg-stone-100" title="{{ __('Wishlist') }}">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>
                    @if ($wishlistCount)<span class="absolute -end-0.5 -top-0.5 grid h-5 min-w-5 place-items-center rounded-full bg-red-500 px-1 text-[11px] font-bold text-white">{{ $wishlistCount }}</span>@endif
                    <span class="sr-only">{{ __('Wishlist') }}</span>
                </a>
            @endauth
            <a href="{{ route('cart.index') }}" class="relative rounded-lg p-2 hover:bg-stone-100" title="{{ __('Cart') }}">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/></svg>
                @if ($cartCount)<span class="absolute -end-0.5 -top-0.5 grid h-5 min-w-5 place-items-center rounded-full bg-gold-400 px-1 text-[11px] font-bold text-ink-950">{{ $cartCount }}</span>@endif
                <span class="sr-only">{{ __('Cart') }}</span>
            </a>
            @auth
                <x-dropdown width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center gap-2 rounded-lg p-1.5 hover:bg-stone-100">
                            <span class="grid h-8 w-8 place-items-center rounded-full bg-ink-100 font-bold text-ink-800">{{ mb_substr(Auth::user()->name, 0, 1) }}</span>
                            <span class="hidden max-w-[8rem] truncate text-sm font-medium lg:block">{{ Auth::user()->name }}</span>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        @if (Auth::user()->isAdmin())
                            <x-dropdown-link :href="route('admin.dashboard')" class="font-semibold text-ink-700">{{ __('Admin panel') }}</x-dropdown-link>
                        @endif
                        <x-dropdown-link :href="route('orders.index')">{{ __('My orders') }}</x-dropdown-link>
                        <x-dropdown-link :href="route('wishlist.index')">{{ __('Wishlist') }}</x-dropdown-link>
                        <x-dropdown-link :href="route('addresses.index')">{{ __('My addresses') }}</x-dropdown-link>
                        <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">{{ __('Log Out') }}</x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            @else
                <a href="{{ route('login') }}" class="btn-outline btn-sm hidden sm:inline-flex">{{ __('Log in') }}</a>
                <a href="{{ route('register') }}" class="btn-primary btn-sm">{{ __('Register') }}</a>
            @endauth
        </nav>
    </div>

    {{-- Mobile search --}}
    <form action="{{ route('books.index') }}" method="GET" class="px-4 pb-3 md:hidden" role="search">
        <input name="q" value="{{ request('q') }}" type="search" aria-label="{{ __('Search') }}"
               placeholder="{{ __('Search by title, author, ISBN or topic…') }}" class="input rounded-full bg-stone-50">
    </form>

    {{-- Categories bar --}}
    <nav class="hidden border-t border-stone-100 bg-white lg:block" aria-label="{{ __('Categories') }}">
        <div class="mx-auto flex max-w-7xl items-center gap-1 overflow-x-auto px-4 sm:px-6">
            <a href="{{ route('books.index') }}" @class(['whitespace-nowrap border-b-2 px-3 py-2.5 text-sm font-medium', 'border-gold-400 text-ink-900' => request()->routeIs('books.index'), 'border-transparent text-stone-600 hover:text-ink-800' => ! request()->routeIs('books.index')])>{{ __('All books') }}</a>
            @foreach ($navCategories as $navCategory)
                @php($active = request()->route('category')?->is($navCategory))
                <a href="{{ route('categories.show', $navCategory) }}" @class(['whitespace-nowrap border-b-2 px-3 py-2.5 text-sm font-medium', 'border-gold-400 text-ink-900' => $active, 'border-transparent text-stone-600 hover:text-ink-800' => ! $active])>{{ $navCategory->label() }}</a>
            @endforeach
        </div>
    </nav>

    {{-- Mobile menu --}}
    <div x-show="menu" x-cloak x-transition @click.outside="menu = false" class="border-t border-stone-100 bg-white lg:hidden">
        <nav class="mx-auto grid max-w-7xl gap-1 px-4 py-3">
            <a href="{{ route('books.index') }}" class="rounded-lg px-3 py-2 font-medium hover:bg-stone-100">{{ __('All books') }}</a>
            @foreach ($navCategories as $navCategory)
                <a href="{{ route('categories.show', $navCategory) }}" class="rounded-lg px-3 py-2 hover:bg-stone-100">{{ $navCategory->label() }}</a>
            @endforeach
            <div class="mt-2 flex items-center gap-2 border-t border-stone-100 pt-3">
                <x-lang-switch />
                @guest <a href="{{ route('login') }}" class="btn-outline btn-sm">{{ __('Log in') }}</a> @endguest
            </div>
        </nav>
    </div>
</header>

@isset($header)
    <div class="border-b border-stone-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6">{{ $header }}</div>
    </div>
@endisset

<main id="main" class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:py-8">
    <x-flash />
    {{ $slot }}
</main>

<footer class="mt-12 bg-ink-950 text-ink-100">
    <div class="mx-auto grid max-w-7xl gap-8 px-4 py-10 sm:px-6 md:grid-cols-4">
        <div class="md:col-span-2">
            <x-logo light />
            <p class="mt-4 max-w-md text-sm leading-7 text-ink-200">{{ __('Antika is an online bookstore for Arab readers, students and researchers: classic and modern novels, and academic references in medicine, engineering, computing and more.') }}</p>
        </div>
        <div>
            <h2 class="mb-3 font-semibold text-white">{{ __('Categories') }}</h2>
            <ul class="grid gap-2 text-sm text-ink-200">
                @foreach ($navCategories->take(5) as $footerCategory)
                    <li><a href="{{ route('categories.show', $footerCategory) }}" class="hover:text-white">{{ $footerCategory->label() }}</a></li>
                @endforeach
            </ul>
        </div>
        <div>
            <h2 class="mb-3 font-semibold text-white">{{ __('Shop with confidence') }}</h2>
            <ul class="grid list-inside list-disc gap-2 text-sm text-ink-200 marker:text-gold-400">
                <li>{{ __('Free shipping on orders over :amount', ['amount' => money(config('midad.free_shipping_from'))]) }}</li>
                <li>{{ __('Cash on delivery') }}</li>
                <li>{{ __('Secure card payment') }}</li>
            </ul>
        </div>
    </div>
    <div class="border-t border-white/10 py-4 text-center text-xs text-ink-300">© {{ date('Y') }} {{ __('Antika') }} — {{ __('Graduation project') }}</div>
</footer>
</body>
</html>
