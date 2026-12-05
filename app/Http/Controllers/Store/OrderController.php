<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        return view('store.orders.index', [
            'orders' => $request->user()->orders()->withCount('items')->paginate(10),
        ]);
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        return view('store.orders.show', ['order' => $order->load('items.book')]);
    }

    /** Customers may cancel only while the order is still being processed. */
    public function cancel(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        if ($order->status !== 'processing') {
            return back()->with('error', __('This order can no longer be cancelled.'));
        }

        $order->transitionTo('cancelled');

        return back()->with('success', __('Your order has been cancelled.'));
    }
}
