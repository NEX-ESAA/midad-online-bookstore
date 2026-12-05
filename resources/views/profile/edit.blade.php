<x-app-layout :title="__('Profile')">
    @include('store.partials.account-nav')
    <h1 class="mb-6 text-2xl font-bold text-ink-900">{{ __('Profile') }}</h1>
    <div class="grid max-w-3xl gap-6">
        <div class="card p-6">@include('profile.partials.update-profile-information-form')</div>
        <div class="card p-6">@include('profile.partials.update-password-form')</div>
        <div class="card p-6">@include('profile.partials.delete-user-form')</div>
    </div>
</x-app-layout>
