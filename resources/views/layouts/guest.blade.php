@php($multira = \Melbedran\Multira\Facades\Multira::getFacadeRoot())
<!DOCTYPE html>
<html lang="{{ $multira->getCurrentLocale() }}" dir="{{ $multira->getCurrentLocaleDirection() }}">
<head>
    <meta charset="utf-8">
    <x-theme-script />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('Antika') }} — {{ __('Online bookstore') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/brand/mark.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-stone-800 antialiased">
<div class="grid min-h-screen lg:grid-cols-2">
    <div class="relative hidden overflow-hidden bg-ink-900 lg:block">
        <img src="{{ asset('images/banners/auth.svg') }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-90">
        <div class="relative flex h-full flex-col justify-between p-12 text-white">
            <a href="{{ route('home') }}"><x-logo light /></a>
            <div>
                <p class="text-3xl font-bold leading-snug">{{ __('Every book you need, from the novel to the reference.') }}</p>
                <p class="mt-3 text-ink-200">{{ __('Join thousands of readers, students and researchers.') }}</p>
            </div>
        </div>
    </div>
    <div class="flex flex-col items-center justify-center bg-paper px-6 py-10">
        <div class="mb-6 flex w-full max-w-md items-center justify-between lg:justify-end">
            <a href="{{ route('home') }}" class="lg:hidden"><x-logo /></a>
            <div class="flex items-center gap-2"><x-theme-toggle /><x-lang-switch /></div>
        </div>
        <div class="card w-full max-w-md p-6 sm:p-8">
            {{ $slot }}
        </div>
        <a href="{{ route('home') }}" class="mt-6 text-sm text-stone-500 hover:text-ink-700">{{ __('Back to the store') }}</a>
    </div>
</div>
</body>
</html>
