@props(['title' => null])
@php
    $multira = \Melbedran\Multira\Facades\Multira::getFacadeRoot();
    $links = [
        ['admin.dashboard', 'Dashboard', 'dashboard.view', 'M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z'],
        ['admin.orders.index', 'Orders', 'orders.view', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
        ['admin.books.index', 'Books', 'books.view', 'M12 6.25v13m0-13C10.8 5.5 9.2 5 7.5 5S4.2 5.5 3 6.25v13C4.2 18.5 5.8 18 7.5 18s3.3.5 4.5 1.25m0-13C13.2 5.5 14.8 5 16.5 5s3.3.5 4.5 1.25v13C19.8 18.5 18.2 18 16.5 18s-3.3.5-4.5 1.25'],
        ['admin.categories.index', 'Categories', 'categories.view', 'M4 6h16M4 12h16M4 18h7'],
        ['admin.inventory.index', 'Inventory', 'inventory.view', 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
        ['admin.customers.index', 'Customers', 'customers.view', 'M17 20h5v-2a3 3 0 00-5.4-1.8M17 20H7m10 0v-2c0-.7-.1-1.3-.4-1.8M7 20H2v-2a3 3 0 015.4-1.8M7 20v-2c0-.7.1-1.3.4-1.8m0 0a5 5 0 019.2 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
        ['admin.reviews.index', 'Reviews', 'reviews.view', 'M11.5 3.5l2.1 4.3 4.7.7-3.4 3.3.8 4.7-4.2-2.2-4.2 2.2.8-4.7L4.7 8.5l4.7-.7z'],
        ['role-permession.roles.index', 'Roles & permissions', 'roles.view', 'M12 3l7 4v5c0 4.4-3 8.3-7 9-4-.7-7-4.6-7-9V7l7-4z'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ $multira->getCurrentLocale() }}" dir="{{ $multira->getCurrentLocaleDirection() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title.' | ' : '' }}{{ __('Midad admin') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/brand/mark.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-100 font-sans text-stone-800 antialiased" x-data="{ side: false }">
<div class="flex min-h-screen">
    <aside :class="side ? 'translate-x-0' : 'ltr:-translate-x-full rtl:translate-x-full'"
           class="fixed inset-y-0 start-0 z-40 w-64 bg-ink-950 text-ink-100 transition lg:static lg:translate-x-0 lg:rtl:translate-x-0">
        <div class="flex h-16 items-center px-5"><a href="{{ route('admin.dashboard') }}"><x-logo light /></a></div>
        <nav class="grid gap-1 px-3 py-4">
            @foreach ($links as [$route, $label, $ability, $icon])
                @can($ability)
                    @php($active = request()->routeIs(str_replace('.index', '.*', $route)) || request()->routeIs($route))
                    <a href="{{ route($route) }}" @class(['flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition', 'bg-white/10 text-white' => $active, 'text-ink-200 hover:bg-white/5 hover:text-white' => ! $active])>
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                        {{ __($label) }}
                    </a>
                @endcan
            @endforeach
            <a href="{{ route('home') }}" class="mt-4 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-ink-300 hover:bg-white/5 hover:text-white">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10h4v-6h6v6h4V10"/></svg>
                {{ __('View store') }}
            </a>
        </nav>
    </aside>
    <div x-show="side" x-cloak @click="side = false" class="fixed inset-0 z-30 bg-black/40 lg:hidden"></div>

    <div class="flex min-w-0 flex-1 flex-col">
        <header class="flex h-16 items-center gap-3 border-b border-stone-200 bg-white px-4 sm:px-6">
            <button @click="side = true" class="rounded-lg p-2 hover:bg-stone-100 lg:hidden" aria-label="{{ __('Menu') }}">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <h1 class="truncate text-lg font-bold text-ink-900">{{ $title }}</h1>
            <div class="ms-auto flex items-center gap-2">
                <x-lang-switch />
                <span class="hidden text-sm text-stone-500 sm:inline">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn-outline btn-sm">{{ __('Log Out') }}</button></form>
            </div>
        </header>
        <main class="flex-1 p-4 sm:p-6">
            <x-flash />
            {{ $slot }}
        </main>
    </div>
</div>
</body>
</html>
