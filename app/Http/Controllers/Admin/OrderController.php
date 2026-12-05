<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('orders.view');

        return view('admin.orders.index', [
            'orders' => Order::with('user')->withCount('items')
                ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
                ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) => $w
                    ->where('number', 'like', '%'.$request->input('q').'%')
                    ->orWhere('ship_recipient', 'like', '%'.$request->input('q').'%')))
                ->latest()->paginate(15)->withQueryString(),
            'statusCounts' => Order::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function show(Order $order): View
    {
        Gate::authorize('orders.view');

        return view('admin.orders.show', ['order' => $order->load('items.book', 'user')]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        Gate::authorize('orders.update');
        $status = $request->validate(['status' => ['required', Rule::in(Order::STATUSES)]])['status'];

        if (! $order->canMoveTo($status)) {
            return back()->with('error', __('An order cannot move from :from to :to.', ['from' => __('status.'.$order->status), 'to' => __('status.'.$status)]));
        }
        $order->transitionTo($status);

        return back()->with('success', __('Order status changed to :status.', ['status' => __('status.'.$status)]));
    }
}
