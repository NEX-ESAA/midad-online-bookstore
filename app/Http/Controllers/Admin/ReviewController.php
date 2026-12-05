<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('reviews.view');
        $status = $request->input('status', 'pending');

        return view('admin.reviews.index', [
            'reviews' => Review::with('user', 'book')
                ->when($status !== 'all', fn ($q) => $q->where('is_approved', $status === 'approved'))
                ->latest()->paginate(15)->withQueryString(),
            'status' => $status,
            'pendingCount' => Review::where('is_approved', false)->count(),
        ]);
    }

    public function approve(Review $review): RedirectResponse
    {
        Gate::authorize('reviews.moderate');
        $review->update(['is_approved' => true]);

        return back()->with('success', __('Review approved.'));
    }

    public function destroy(Review $review): RedirectResponse
    {
        Gate::authorize('reviews.moderate');
        $review->delete();

        return back()->with('success', __('Review deleted.'));
    }
}
