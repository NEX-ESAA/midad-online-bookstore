<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(Request $request): View
    {
        return view('store.wishlist', [
            'books' => $request->user()->wishlist()->with('category')->latest('wishlist_items.created_at')->get(),
        ]);
    }

    public function toggle(Request $request, Book $book): RedirectResponse
    {
        $result = $request->user()->wishlist()->toggle($book->id);

        return back()->with('success', $result['attached']
            ? __('Added to your wishlist.')
            : __('Removed from your wishlist.'));
    }
}
