<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Order;
use App\Models\User;
use App\Support\Cart;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Sample orders over the last 30 days in every status. Each order mostly draws from one or two
 * categories, so "customers also bought" has real patterns to find.
 */
class OrderSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(2026);
        $books = Book::all()->groupBy('category_id');
        $categoryIds = $books->keys()->all();
        $customers = User::where('email', 'like', '%@example.com')->get();
        $demo = User::where('email', 'customer@antika.test')->first();

        // The demo customer gets one order in each status, with fixed books, so the demo is predictable.
        $fixed = [
            ['delivered', 'card', 26, ['Clean Code', 'The Pragmatic Programmer']],
            ['delivered', 'cod', 18, ['أولاد حارتنا', 'بين القصرين', 'موسم الهجرة إلى الشمال']],
            ['shipped', 'card', 3, ['Design Patterns']],
            ['processing', 'cod', 0, ['العادات الذرية', 'Deep Work']],
            ['cancelled', 'cod', 9, ['عزازيل']],
        ];
        foreach ($fixed as [$status, $method, $daysAgo, $titles]) {
            $items = Book::whereIn('title', $titles)->get()->map(fn ($b) => [$b, 1])->all();
            $this->makeOrder($demo, $items, $status, $method, now()->subDays($daysAgo)->setTime(10 + $daysAgo % 8, 15));
        }

        for ($n = 0; $n < 46; $n++) {
            $customer = $customers[$n % $customers->count()];
            $main = $categoryIds[mt_rand(0, count($categoryIds) - 1)];
            $pool = $books[$main]->concat(mt_rand(0, 2) === 0 ? $books[$categoryIds[mt_rand(0, count($categoryIds) - 1)]] : collect());
            $items = $pool->sortBy(fn () => mt_rand())->values()->take(mt_rand(1, 4))->map(fn ($b) => [$b, mt_rand(1, 10) > 8 ? 2 : 1])->values()->all();

            $daysAgo = mt_rand(0, 30);
            // Older orders are further along; a few of each are cancelled.
            $status = match (true) {
                $n % 9 === 0 => 'cancelled',
                $daysAgo > 12 => 'delivered',
                $daysAgo > 5 => mt_rand(0, 2) ? 'delivered' : 'shipped',
                default => mt_rand(0, 2) ? 'processing' : 'shipped',
            };
            $this->makeOrder($customer, $items, $status, mt_rand(0, 1) ? 'card' : 'cod', now()->subDays($daysAgo)->setTime(mt_rand(8, 22), mt_rand(0, 59)));
        }

        // A year of finished orders before that, growing month by month, so the dashboard charts have history.
        // The demo customer is left out so her recommendations stay predictable.
        $others = $customers->where('email', '!=', 'customer@antika.test')->values();
        for ($n = 0; $n < 140; $n++) {
            $main = $categoryIds[mt_rand(0, count($categoryIds) - 1)];
            $items = $books[$main]->sortBy(fn () => mt_rand())->values()->take(mt_rand(1, 3))->map(fn ($b) => [$b, mt_rand(1, 10) > 8 ? 2 : 1])->values()->all();
            $daysAgo = 31 + (int) floor(334 * (1 - sqrt(mt_rand(0, 1000) / 1000))); // fewer orders the further back, so sales grow over the year
            $status = $n % 11 === 0 ? 'cancelled' : 'delivered';
            $this->makeOrder($others[$n % $others->count()], $items, $status, mt_rand(0, 1) ? 'card' : 'cod', now()->subDays($daysAgo)->setTime(mt_rand(8, 22), mt_rand(0, 59)));
        }

        // sales_count reflects every non-cancelled order.
        DB::table('books')->update(['sales_count' => DB::raw('(select coalesce(sum(quantity), 0) from order_items join orders on orders.id = order_items.order_id where order_items.book_id = books.id and orders.status != \'cancelled\')')]);
    }

    /** @param array<int, array{0: Book, 1: int}> $items */
    private function makeOrder(User $user, array $items, string $status, string $method, Carbon $at): void
    {
        $address = $user->addresses()->first();
        $lines = collect($items)->map(fn ($pair) => [
            'book_id' => $pair[0]->id, 'title' => $pair[0]->title, 'price' => $pair[0]->price,
            'quantity' => $pair[1], 'line_total' => round($pair[0]->price * $pair[1], 2),
        ]);
        $subtotal = round($lines->sum('line_total'), 2);
        $shipping = Cart::shippingFor($subtotal);
        $paid = $method === 'card' || $status === 'delivered';

        $order = Order::create([
            'user_id' => $user->id,
            'number' => 'AN-'.$at->format('ymd').'-'.mt_rand(1000, 9999),
            'status' => $status,
            'payment_method' => $method,
            'payment_status' => $status === 'cancelled' && $method === 'card' ? 'refunded' : ($paid ? 'paid' : 'pending'),
            'payment_reference' => $method === 'card' ? 'DEMO-'.strtoupper(substr(md5($at.$user->id), 0, 10)) : null,
            'card_last4' => $method === 'card' ? '4242' : null,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $subtotal + $shipping,
            'ship_recipient' => $address->recipient,
            'ship_phone' => $address->phone,
            'ship_city' => $address->city,
            'ship_address' => collect([$address->district, $address->street])->filter()->implode('، '),
            'paid_at' => $paid ? ($method === 'card' ? $at : $at->copy()->addDays(4)) : null,
            'shipped_at' => in_array($status, ['shipped', 'delivered']) ? $at->copy()->addDay() : null,
            'delivered_at' => $status === 'delivered' ? $at->copy()->addDays(4) : null,
            'cancelled_at' => $status === 'cancelled' ? $at->copy()->addHours(5) : null,
        ]);
        $order->forceFill(['created_at' => $at, 'updated_at' => $at])->save();
        $order->items()->createMany($lines->all());
    }
}
