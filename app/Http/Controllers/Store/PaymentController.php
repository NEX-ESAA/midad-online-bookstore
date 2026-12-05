<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Support\DemoPayment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function create(Request $request, Order $order): View|RedirectResponse
    {
        if ($redirect = $this->guard($request, $order)) {
            return $redirect;
        }

        return view('store.payment', ['order' => $order]);
    }

    public function store(Request $request, Order $order, DemoPayment $gateway): RedirectResponse
    {
        if ($redirect = $this->guard($request, $order)) {
            return $redirect;
        }

        $data = $request->validate([
            'card_name' => ['required', 'string', 'max:100'],
            'card_number' => ['required', 'string', 'max:25'],
            'card_expiry' => ['required', 'string', 'max:7'],
            'card_cvc' => ['required', 'string', 'max:4'],
        ]);

        $result = $gateway->charge($data['card_number'], $data['card_expiry'], $data['card_cvc']);
        if (! $result['ok']) {
            return back()->withInput($request->only('card_name', 'card_expiry'))
                ->withErrors(['card_number' => __('payment.'.$result['error'])]);
        }

        $order->update([
            'payment_status' => 'paid',
            'payment_reference' => $result['reference'],
            'card_last4' => $result['last4'],
            'paid_at' => now(),
        ]);

        return redirect()->route('orders.show', $order)->with('success', __('Payment successful. Thank you for your order!'));
    }

    /** Only the owner can pay, and only an unpaid, active card order. */
    private function guard(Request $request, Order $order): ?RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        if ($order->payment_method !== 'card' || $order->payment_status !== 'pending' || $order->status === 'cancelled') {
            return redirect()->route('orders.show', $order);
        }

        return null;
    }
}
