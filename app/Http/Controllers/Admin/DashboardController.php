<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Order;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        Gate::authorize('dashboard.view');

        // Rolling windows: the last 30 days against the 30 days before them.
        $now = now();
        $from = $now->copy()->subDays(30);
        $prevFrom = $now->copy()->subDays(60);
        $sales = fn () => Order::where('status', '!=', 'cancelled');
        $customers = fn () => User::where('super_admin', false)->doesntHave('roles');

        $current = $sales()->where('created_at', '>=', $from);
        $previous = $sales()->whereBetween('created_at', [$prevFrom, $from]);
        $revenue = (float) (clone $current)->sum('total');
        $revenuePrev = (float) (clone $previous)->sum('total');
        $orders = (clone $current)->count();
        $ordersPrev = (clone $previous)->count();
        $newCustomers = $customers()->where('created_at', '>=', $from)->count();
        $newCustomersPrev = $customers()->whereBetween('created_at', [$prevFrom, $from])->count();

        $metrics = [
            ['Revenue (30 days)', money($revenue), $this->change($revenue, $revenuePrev), 'M12 8c-1.7 0-3 .9-3 2s1.3 2 3 2 3 .9 3 2-1.3 2-3 2m0-8c1.1 0 2.1.4 2.6 1M12 8V7m0 1v8m0 0v1m0-1c-1.1 0-2.1-.4-2.6-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['Orders (30 days)', number_format($orders), $this->change($orders, $ordersPrev), 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'],
            ['New customers', number_format($newCustomers), $this->change($newCustomers, $newCustomersPrev), 'M17 20h5v-2a3 3 0 00-5.4-1.8M17 20H7m10 0v-2c0-.7-.1-1.3-.4-1.8M7 20H2v-2a3 3 0 015.4-1.8M7 20v-2c0-.7.1-1.3.4-1.8m0 0a5 5 0 019.2 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
            ['Average order', money($orders ? $revenue / $orders : 0), $this->change($orders ? $revenue / $orders : 0, $ordersPrev ? $revenuePrev / $ordersPrev : 0), 'M9 7h6m0 10v-3m-3 3v-6m-3 6v-1M6 21h12a2 2 0 002-2V5a2 2 0 00-2-2H6a2 2 0 00-2 2v14a2 2 0 002 2z'],
        ];

        // Last 12 calendar months, grouped in PHP so the query works on any database.
        $months = collect(range(11, 0))->map(fn ($i) => $now->copy()->startOfMonth()->subMonths($i));
        $byMonth = $sales()->where('created_at', '>=', $months->first())->get(['created_at', 'total'])
            ->groupBy(fn ($o) => $o->created_at->format('Y-m'))->map->sum('total');
        $monthly = [
            'labels' => $months->map(fn (Carbon $m) => $m->translatedFormat('M'))->all(),
            'values' => $months->map(fn (Carbon $m) => round((float) ($byMonth[$m->format('Y-m')] ?? 0)))->all(),
        ];

        $days = collect(range(29, 0))->map(fn ($i) => $now->copy()->subDays($i)->startOfDay());
        $byDay = $sales()->where('created_at', '>=', $days->first())->get(['created_at', 'total'])
            ->groupBy(fn ($o) => $o->created_at->toDateString());
        $daily = [
            'labels' => $days->map(fn (Carbon $d) => $d->format('d/m'))->all(),
            'revenue' => $days->map(fn (Carbon $d) => round((float) ($byDay[$d->toDateString()] ?? collect())->sum('total')))->all(),
            'orders' => $days->map(fn (Carbon $d) => ($byDay[$d->toDateString()] ?? collect())->count())->all(),
        ];

        $target = (float) config('midad.sales_target');
        $statusCounts = Order::selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status');

        return view('admin.dashboard', [
            'metrics' => $metrics,
            'monthly' => $monthly,
            'daily' => $daily,
            'target' => [
                'goal' => $target,
                'revenue' => $revenue,
                'today' => (float) $sales()->where('created_at', '>=', $now->copy()->startOfDay())->sum('total'),
                'percent' => $target > 0 ? round($revenue / $target * 100, 1) : 0,
                'change' => $this->change($revenue, $revenuePrev),
            ],
            'statusCounts' => $statusCounts,
            'totals' => [
                'revenue' => (float) $sales()->sum('total'),
                'books' => Book::count(),
                'pending_reviews' => Review::where('is_approved', false)->count(),
                'low_stock' => Book::lowStock()->count(),
            ],
            'lowStock' => Book::lowStock()->orderBy('stock')->limit(6)->get(),
            'latestOrders' => Order::with('user', 'items.book')->latest()->limit(6)->get(),
            'topBooks' => Book::with('category')->orderByDesc('sales_count')->limit(5)->get(),
        ]);
    }

    /** Percent change from the previous period; null when there is nothing to compare with. */
    private function change(float $current, float $previous): ?float
    {
        return $previous > 0 ? round(($current - $previous) / $previous * 100, 1) : null;
    }
}
