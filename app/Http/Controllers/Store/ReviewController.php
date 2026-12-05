<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /** Only customers who received the book may review it; reviews wait for admin approval. */
    public function store(Request $request, Book $book): RedirectResponse
    {
        $user = $request->user();
        $purchased = $user->orders()->where('status', 'delivered')
            ->whereHas('items', fn ($q) => $q->where('book_id', $book->id))->exists();
        abort_unless($purchased, 403, __('You can review a book after it has been delivered to you.'));

        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $book->reviews()->updateOrCreate(['user_id' => $user->id], $data + ['is_approved' => false]);

        return back()->with('success', __('Thank you! Your review will appear after moderation.'));
    }
}
