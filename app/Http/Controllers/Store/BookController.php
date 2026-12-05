<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Support\Recommender;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BookController extends Controller
{
    public function show(Request $request, Book $book, Recommender $recommender): View
    {
        abort_unless($book->is_active, 404);
        $book->load('category');
        $user = $request->user();

        if ($user) {
            // Remember the view for "recommended for you".
            DB::table('book_views')->upsert(
                [['user_id' => $user->id, 'book_id' => $book->id, 'views' => 1, 'viewed_at' => now()]],
                ['user_id', 'book_id'],
                ['views' => DB::raw('views + 1'), 'viewed_at' => now()],
            );
        }

        return view('store.book', [
            'book' => $book,
            'reviews' => $book->approvedReviews()->with('user')->paginate(5),
            'ratingBreakdown' => $book->approvedReviews()->reorder()->selectRaw('rating, count(*) as total')->groupBy('rating')->pluck('total', 'rating'),
            'myReview' => $user ? $book->reviews()->where('user_id', $user->id)->first() : null,
            'canReview' => $user && $user->orders()->where('status', 'delivered')
                ->whereHas('items', fn ($q) => $q->where('book_id', $book->id))->exists(),
            'inWishlist' => $user && $user->wishlist()->whereKey($book->id)->exists(),
            'alsoBought' => $recommender->alsoBought($book, 6),
        ]);
    }
}
