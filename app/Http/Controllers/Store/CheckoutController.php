<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Order;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(Request $request, Cart $cart): View|RedirectResponse
    {
        $lines = $cart->lines();
        if ($lines->isEmpty()) {
            return redirect()->route('cart.index')->with('error', __('Your cart is empty.'));
        }
        $subtotal = $cart->subtotal($lines);

        return view('store.checkout', [
            'lines' => $lines,
            'subtotal' => $subtotal,
            'shipping' => Cart::shippingFor($subtotal),
            'addresses' => $request->user()->addresses,
        ]);
    }

    public function store(Request $request, Cart $cart): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'address_id' => ['nullable', 'integer'],
            'recipient' => ['required_without:address_id', 'nullable', 'string', 'max:100'],
            'phone' => ['required_without:address_id', 'nullable', 'string', 'max:30'],
            'city' => ['required_without:address_id', 'nullable', 'string', 'max:100'],
            'street' => ['required_without:address_id', 'nullable', 'string', 'max:255'],
            'save_address' => ['nullable', 'boolean'],
            'payment_method' => ['required', 'in:cod,card'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $address = isset($data['address_id']) ? $user->addresses()->findOrFail($data['address_id']) : null;
        if (! $address && ! empty($data['save_address'])) {
            $address = $user->addresses()->create([
                'recipient' => $data['recipient'], 'phone' => $data['phone'], 'city' => $data['city'],
                'street' => $data['street'], 'is_default' => ! $user->addresses()->exists(),
            ]);
        }

        $raw = $cart->raw();
        if (! $raw) {
            return redirect()->route('cart.index')->with('error', __('Your cart is empty.'));
        }

        $order = DB::transaction(function () use ($raw, $user, $data, $address) {
            $books = Book::active()->whereIn('id', array_keys($raw))->lockForUpdate()->get()->keyBy('id');
            $items = [];
            foreach ($raw as $bookId => $qty) {
                $book = $books[$bookId] ?? null;
                if (! $book || $book->stock < $qty) {
                    throw ValidationException::withMessages(['cart' => __('":title" does not have enough stock. Please update your cart.', ['title' => $book?->title ?? '#'.$bookId])]);
                }
                $items[] = ['book_id' => $book->id, 'title' => $book->title, 'price' => $book->price, 'quantity' => $qty, 'line_total' => round($book->price * $qty, 2)];
                $book->decrement('stock', $qty);
                $book->increment('sales_count', $qty);
            }

            $subtotal = round(array_sum(array_column($items, 'line_total')), 2);
            $shipping = Cart::shippingFor($subtotal);

            $order = $user->orders()->create([
                'number' => Order::newNumber(),
                'status' => 'processing',
                'payment_method' => $data['payment_method'],
                'payment_status' => 'pending',
                'subtotal' => $subtotal,
                'shipping' => $shipping,
                'total' => $subtotal + $shipping,
                'ship_recipient' => $address->recipient ?? $data['recipient'],
                'ship_phone' => $address->phone ?? $data['phone'],
                'ship_city' => $address->city ?? $data['city'],
                'ship_address' => $address ? collect([$address->district, $address->street])->filter()->implode('، ') : $data['street'],
                'notes' => $data['notes'] ?? null,
            ]);
            $order->items()->createMany($items);

            return $order;
        });

        $cart->clear();

        return $order->payment_method === 'card'
            ? redirect()->route('payments.create', $order)
            : redirect()->route('orders.show', $order)->with('success', __('Your order has been placed. You will pay on delivery.'));
    }
}
