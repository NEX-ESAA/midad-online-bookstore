<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <x-theme-script />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — {{ __('Antika') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/brand/mark.svg') }}">
    @vite(['resources/css/app.css'])
</head>
<body class="grid min-h-screen place-items-center bg-paper p-6 font-sans text-ink-900 antialiased">
    <main class="text-center">
        <a href="{{ url('/') }}" class="inline-block"><img src="{{ asset('images/brand/mark.svg') }}" alt="{{ __('Antika') }}" class="mx-auto h-16 w-16 dark:hidden"><img src="{{ asset('images/brand/mark-dark.svg') }}" alt="{{ __('Antika') }}" class="mx-auto h-16 w-16 hidden dark:block"></a>
        <p class="mt-6 text-6xl font-bold text-gold-500">@yield('code')</p>
        <h1 class="mt-3 text-xl font-semibold">@yield('message')</h1>
        <a href="{{ url('/') }}" class="btn-primary mt-8">{{ __('Back to the store') }}</a>
    </main>
</body>
</html>
