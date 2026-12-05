@foreach (['success' => 'border-emerald-200 bg-emerald-50 text-emerald-800', 'error' => 'border-red-200 bg-red-50 text-red-800', 'status' => 'border-ink-200 bg-ink-50 text-ink-800'] as $key => $classes)
    @if (session($key) && ! ($key === 'status' && in_array(session('status'), ['profile-updated', 'password-updated', 'verification-link-sent'])))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)" x-transition
             class="mb-4 flex items-start justify-between gap-3 rounded-xl border px-4 py-3 text-sm {{ $classes }}" role="alert">
            <span>{{ session($key) }}</span>
            <button type="button" @click="show = false" class="opacity-60 hover:opacity-100" aria-label="{{ __('Close') }}">✕</button>
        </div>
    @endif
@endforeach
@if ($errors->has('cart'))
    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">{{ $errors->first('cart') }}</div>
@endif
