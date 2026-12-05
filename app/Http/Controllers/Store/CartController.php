<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Cart $cart): View
    {
        $lines = $cart->lines();
        $subtotal = $cart->subtotal($lines);

        return view('store.cart', [
            'lines' => $lines,
            'subtotal' => $subtotal,
            'shipping' => Cart::shippingFor($subtotal),
        ]);
    }

    public function store(Request $request, Book $book, Cart $cart): RedirectResponse
    {
        abort_unless($book->is_active, 404);
        $request->validate(['quantity' => ['nullable', 'integer', 'min:1', 'max:'.config('midad.max_quantity_per_item')]]);
        $quantity = max(1, $request->integer('quantity', 1));

        if (! $book->inStock()) {
            return back()->with('error', __('Sorry, this book is out of stock.'));
        }

        $before = $cart->raw()[$book->id] ?? 0;
        $stored = $cart->put($book, $quantity);

        return back()->with($stored > $before ? 'success' : 'error', $stored > $before
            ? __(':title was added to your cart.', ['title' => $book->title])
            : __('You already have the maximum available quantity in your cart.'));
    }

    public function update(Request $request, Book $book, Cart $cart): RedirectResponse
    {
        $quantity = (int) $request->validate(['quantity' => ['required', 'integer', 'min:0', 'max:'.config('midad.max_quantity_per_item')]])['quantity'];
        $stored = $cart->put($book, $quantity, add: false);

        return back()->with($stored < $quantity ? 'error' : 'success', $stored < $quantity
            ? __('Only :count copies are available.', ['count' => $stored])
            : __('Cart updated.'));
    }

    public function destroy(Book $book, Cart $cart): RedirectResponse
    {
        $cart->remove($book->id);

        return back()->with('success', __('Removed from cart.'));
    }
}
