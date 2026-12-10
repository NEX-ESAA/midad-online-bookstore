@props(['title' => null])
@php
    // Layout styled after the TailAdmin dashboard template (MIT): white sidebar, sticky header, page breadcrumb.
    $multira = \Melbedran\Multira\Facades\Multira::getFacadeRoot();
    $groups = [
        'Menu' => [
            ['admin.dashboard', 'Dashboard', 'dashboard.view', 'M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z'],
            ['admin.orders.index', 'Orders', 'orders.view', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
            ['admin.books.index', 'Books', 'books.view', 'M12 6.25v13m0-13C10.8 5.5 9.2 5 7.5 5S4.2 5.5 3 6.25v13C4.2 18.5 5.8 18 7.5 18s3.3.5 4.5 1.25m0-13C13.2 5.5 14.8 5 16.5 5s3.3.5 4.5 1.25v13C19.8 18.5 18.2 18 16.5 18s-3.3.5-4.5 1.25'],
            ['admin.categories.index', 'Categories', 'categories.view', 'M4 6h16M4 12h16M4 18h7'],
            ['admin.inventory.index', 'Inventory', 'inventory.view', 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
        ],
        'People' => [
            ['admin.customers.index', 'Customers', 'customers.view', 'M17 20h5v-2a3 3 0 00-5.4-1.8M17 20H7m10 0v-2c0-.7-.1-1.3-.4-1.8M7 20H2v-2a3 3 0 015.4-1.8M7 20v-2c0-.7.1-1.3.4-1.8m0 0a5 5 0 019.2 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
            ['admin.reviews.index', 'Reviews', 'reviews.view', 'M11.5 3.5l2.1 4.3 4.7.7-3.4 3.3.8 4.7-4.2-2.2-4.2 2.2.8-4.7L4.7 8.5l4.7-.7z'],
            ['role-permession.roles.index', 'Roles & permissions', 'roles.view', 'M12 3l7 4v5c0 4.4-3 8.3-7 9-4-.7-7-4.6-7-9V7l7-4z'],
        ],
    ];
    $user = Auth::user();
@endphp
<!DOCTYPE html>
<html lang="{{ $multira->getCurrentLocale() }}" dir="{{ $multira->getCurrentLocaleDirection() }}">
<head>
    <meta charset="utf-8">
    <x-theme-script />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title.' | ' : '' }}{{ __('Antika admin') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/brand/mark.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/admin.js'])
</head>
<body class="admin bg-gray-50 font-sans text-gray-800 antialiased"
      x-data="{ open: false, collapsed: JSON.parse(localStorage.getItem('midad.sidebar') ?? 'false') }"
      x-init="$watch('collapsed', v => localStorage.setItem('midad.sidebar', v))">
<div class="flex h-screen overflow-hidden">
    {{-- Sidebar --}}
    <aside :class="[open ? 'translate-x-0' : 'ltr:-translate-x-full rtl:translate-x-full', collapsed ? 'lg:w-[90px]' : 'lg:w-[290px]']"
           class="fixed inset-y-0 start-0 z-50 flex w-[290px] flex-col overflow-y-auto border-e border-gray-200 bg-white px-5 transition-all duration-300 lg:static lg:translate-x-0 lg:rtl:translate-x-0">
        <div class="flex h-[76px] shrink-0 items-center" :class="collapsed ? 'lg:justify-center' : ''">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/brand/mark.svg') }}" alt="" class="h-10 w-10 dark:hidden"><img src="{{ asset('images/brand/mark-dark.svg') }}" alt="" class="h-10 w-10 hidden dark:block">
                <span :class="collapsed ? 'lg:hidden' : ''" class="leading-tight">
                    <span class="block text-xl font-bold text-gray-900">{{ __('Antika') }}</span>
                    <span class="block text-theme-xs text-gray-500">{{ __('Admin panel') }}</span>
                </span>
            </a>
        </div>
        <nav class="flex-1 pb-6">
            @foreach ($groups as $group => $links)
                @php($visible = collect($links)->filter(fn ($l) => Gate::allows($l[2])))
                @continue($visible->isEmpty())
                <h3 class="mb-3 mt-5 text-theme-xs uppercase text-gray-400" :class="collapsed ? 'lg:text-center' : ''">
                    <span :class="collapsed ? 'lg:hidden' : ''">{{ __($group) }}</span>
                    <span :class="collapsed ? 'lg:inline' : ''" class="hidden">•••</span>
                </h3>
                <ul class="grid gap-1">
                    @foreach ($visible as [$route, $label, $ability, $icon])
                        @php($active = request()->routeIs(str_replace('.index', '.*', $route)) || request()->routeIs($route))
                        <li>
                            <a href="{{ route($route) }}" title="{{ __($label) }}" @class(['menu-item group', 'menu-item-active' => $active, 'menu-item-inactive' => ! $active]) :class="collapsed ? 'lg:justify-center' : ''">
                                <svg @class(['h-6 w-6 shrink-0', 'text-brand-500' => $active, 'text-gray-500 group-hover:text-gray-700' => ! $active]) fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                                <span :class="collapsed ? 'lg:hidden' : ''">{{ __($label) }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endforeach
        </nav>
        <div :class="collapsed ? 'lg:hidden' : ''" class="mb-6 rounded-2xl bg-gray-50 p-4 text-center">
            <p class="text-theme-sm font-semibold text-gray-900">{{ __('Antika store') }}</p>
            <p class="mt-1 text-theme-xs text-gray-500">{{ __('See the store the way customers see it.') }}</p>
            <a href="{{ route('home') }}" target="_blank" class="btn-primary btn-sm mt-3 w-full">{{ __('View store') }}</a>
        </div>
    </aside>
    <div x-show="open" x-cloak x-transition.opacity @click="open = false" class="fixed inset-0 z-40 bg-black/60 lg:hidden"></div>

    {{-- Content --}}
    <div class="relative flex min-w-0 flex-1 flex-col overflow-y-auto overflow-x-hidden">
        <header class="sticky top-0 z-30 flex h-[72px] shrink-0 items-center gap-3 border-b border-gray-200 bg-white px-4 lg:px-6">
            <button @click="window.innerWidth >= 1024 ? collapsed = !collapsed : open = true"
                    class="grid h-11 w-11 place-items-center rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-50 hover:text-gray-700" aria-label="{{ __('Menu') }}">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 6h16M4 12h10M4 18h16"/></svg>
            </button>
            <div class="ms-auto flex items-center gap-2 sm:gap-3">
                <a href="{{ route('home') }}" target="_blank" class="hidden h-11 items-center gap-2 rounded-full border border-gray-200 px-4 text-theme-sm text-gray-600 hover:bg-gray-50 sm:inline-flex">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10h4v-6h6v6h4V10"/></svg>
                    {{ __('View store') }}
                </a>
                <x-theme-toggle class="h-11 w-11" />
                <div class="grid h-11 place-items-center rounded-full border border-gray-200 px-4 text-theme-sm"><x-lang-switch /></div>
                <div class="relative" x-data="{ menu: false }" @click.outside="menu = false">
                    <button @click="menu = !menu" class="flex items-center gap-3 text-gray-700">
                        <span class="grid h-11 w-11 place-items-center rounded-full bg-brand-50 text-lg font-bold text-brand-500">{{ mb_substr($user->name, 0, 1) }}</span>
                        <span class="hidden text-theme-sm font-medium sm:block">{{ $user->name }}</span>
                        <svg class="h-4 w-4 text-gray-500 transition" :class="menu && 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></svg>
                    </button>
                    <div x-show="menu" x-cloak x-transition class="absolute end-0 mt-4 w-64 rounded-2xl border border-gray-200 bg-white p-3 shadow-theme-lg">
                        <p class="px-3 text-theme-sm font-medium text-gray-800">{{ $user->name }}</p>
                        <p class="px-3 text-theme-xs text-gray-500"><bdi>{{ $user->email }}</bdi></p>
                        <ul class="mt-3 grid gap-1 border-b border-gray-200 pb-3 pt-3">
                            <li><a href="{{ route('profile.edit') }}" class="menu-item menu-item-inactive">{{ __('Profile') }}</a></li>
                            <li><a href="{{ route('home') }}" class="menu-item menu-item-inactive">{{ __('View store') }}</a></li>
                        </ul>
                        <form method="POST" action="{{ route('logout') }}" class="mt-2">@csrf<button class="menu-item menu-item-inactive w-full">{{ __('Log Out') }}</button></form>
                    </div>
                </div>
            </div>
        </header>

        <main class="mx-auto w-full max-w-screen-2xl p-4 pb-20 md:p-6">
            @if ($title)
                <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-title-sm font-semibold text-gray-800">{{ $title }}</h2>
                    <nav class="text-theme-sm" aria-label="breadcrumb">
                        <ol class="flex items-center gap-1.5 text-gray-500">
                            <li><a href="{{ route('admin.dashboard') }}" class="hover:text-brand-500">{{ __('Dashboard') }}</a></li>
                            @unless (request()->routeIs('admin.dashboard'))
                                <li class="rtl:rotate-180">›</li>
                                <li class="text-gray-800">{{ $title }}</li>
                            @endunless
                        </ol>
                    </nav>
                </div>
            @endif
            <x-flash />
            {{ $slot }}
        </main>
    </div>
</div>
</body>
</html>
