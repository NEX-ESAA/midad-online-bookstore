<?php

namespace App\Support;

use App\Models\Book;
use Illuminate\Support\Collection;

/** Session cart: stores [book_id => quantity] and prices it from the database on every read. */
class Cart
{
    private const KEY = 'cart';

    public function raw(): array
    {
        return session(self::KEY, []);
    }

    /** @return Collection<int, object{book: Book, quantity: int, line_total: float}> */
    public function lines(): Collection
    {
        $raw = $this->raw();
        if (! $raw) {
            return collect();
        }

        $books = Book::active()->whereIn('id', array_keys($raw))->get()->keyBy('id');

        return collect($raw)
            ->filter(fn ($qty, $id) => $books->has($id))
            ->map(fn ($qty, $id) => (object) [
                'book' => $books[$id],
                'quantity' => (int) $qty,
                'line_total' => round($books[$id]->price * $qty, 2),
            ])
            ->values();
    }

    public function count(): int
    {
        return (int) array_sum($this->raw());
    }

    /** Add (or set) a quantity, capped by stock and the per-item maximum. Returns the quantity stored. */
    public function put(Book $book, int $quantity, bool $add = true): int
    {
        $raw = $this->raw();
        $wanted = ($add ? ($raw[$book->id] ?? 0) : 0) + $quantity;
        $quantity = max(0, min($wanted, $book->stock, config('midad.max_quantity_per_item')));

        if ($quantity === 0) {
            unset($raw[$book->id]);
        } else {
            $raw[$book->id] = $quantity;
        }
        session([self::KEY => $raw]);

        return $quantity;
    }

    public function remove(int $bookId): void
    {
        $raw = $this->raw();
        unset($raw[$bookId]);
        session([self::KEY => $raw]);
    }

    public function clear(): void
    {
        session()->forget(self::KEY);
    }

    public function subtotal(?Collection $lines = null): float
    {
        return round(($lines ?? $this->lines())->sum('line_total'), 2);
    }

    public static function shippingFor(float $subtotal): float
    {
        return $subtotal <= 0 || $subtotal >= config('midad.free_shipping_from') ? 0.0 : (float) config('midad.shipping_fee');
    }
}
