<x-admin-layout :title="__('Reviews')">
    <div class="mb-4 flex flex-wrap gap-2">
        @foreach (['pending' => __('Awaiting approval'), 'approved' => __('Approved'), 'all' => __('All')] as $key => $label)
            <a href="{{ route('admin.reviews.index', ['status' => $key]) }}" @class(['btn-sm btn', 'bg-ink-800 text-white' => $status === $key, 'border border-stone-200 bg-white text-stone-700' => $status !== $key])>{{ $label }}@if ($key === 'pending') <span class="badge bg-amber-400 text-ink-950">{{ $pendingCount }}</span>@endif</a>
        @endforeach
    </div>
    <div class="grid gap-3">
        @forelse ($reviews as $review)
            <article class="card flex flex-col gap-3 p-5 sm:flex-row sm:items-start">
                <img src="{{ $review->book->coverUrl() }}" alt="" class="h-20 w-14 rounded object-cover">
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('books.show', $review->book) }}" target="_blank" class="font-semibold hover:underline"><bdi>{{ $review->book->title }}</bdi></a>
                        <x-stars :rating="$review->rating" />
                        @unless ($review->is_approved)<span class="badge bg-amber-100 text-amber-800">{{ __('Awaiting approval') }}</span>@endunless
                    </div>
                    <p class="mt-1 text-xs text-stone-500">{{ $review->user->name }} · {{ $review->created_at->translatedFormat('j M Y') }}</p>
                    <p class="mt-2 text-stone-700">{{ $review->comment ?: '—' }}</p>
                </div>
                @can('reviews.moderate')
                    <div class="flex gap-2">
                        @unless ($review->is_approved)
                            <form method="POST" action="{{ route('admin.reviews.approve', $review) }}">@csrf @method('PATCH')<button class="btn-primary btn-sm">{{ __('Approve') }}</button></form>
                        @endunless
                        <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" onsubmit="return confirm('{{ __('Delete this review?') }}')">@csrf @method('DELETE')<button class="btn-sm btn border border-red-200 bg-white text-red-600 hover:bg-red-50">{{ __('Delete') }}</button></form>
                    </div>
                @endcan
            </article>
        @empty
            <div class="card p-10 text-center text-stone-500">{{ __('No reviews here.') }}</div>
        @endforelse
    </div>
    <div class="mt-4">{{ $reviews->links() }}</div>
</x-admin-layout>
