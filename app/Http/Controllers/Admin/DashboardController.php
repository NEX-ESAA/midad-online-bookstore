<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Order;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        Gate::authorize('dashboard.view');

        $sales = Order::where('status', '!=', 'cancelled');

        // Revenue per day for the last 14 days (cancelled orders excluded).
        $days = collect(range(13, 0))->map(fn ($i) => now()->subDays($i)->toDateString());
        $daily = (clone $sales)->where('created_at', '>=', now()->subDays(13)->startOfDay())
            ->selectRaw('date(created_at) as day, sum(total) as revenue, count(*) as orders')
            ->groupBy('day')->get()->keyBy('day');

        return view('admin.dashboard', [
            'stats' => [
                'revenue' => (clone $sales)->sum('total'),
                'revenue_month' => (clone $sales)->where('created_at', '>=', now()->startOfMonth())->sum('total'),
                'orders' => Order::count(),
                'customers' => User::where('super_admin', false)->doesntHave('roles')->count(),
                'books' => Book::count(),
                'low_stock' => Book::lowStock()->count(),
                'pending_reviews' => Review::where('is_approved', false)->count(),
            ],
            'statusCounts' => Order::select('status', DB::raw('count(*) as total'))->groupBy('status')->pluck('total', 'status'),
            'chart' => $days->map(fn ($d) => ['day' => $d, 'revenue' => (float) ($daily[$d]->revenue ?? 0), 'orders' => (int) ($daily[$d]->orders ?? 0)]),
            'lowStock' => Book::lowStock()->orderBy('stock')->limit(8)->get(),
            'latestOrders' => Order::with('user')->latest()->limit(8)->get(),
            'topBooks' => Book::orderByDesc('sales_count')->limit(5)->get(),
        ]);
    }
}
