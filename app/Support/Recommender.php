<?php

namespace App\Support;

use App\Models\Book;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class Recommender
{
    /** Signal weights: a purchase says more about taste than a wishlist entry, which says more than a view. */
    public const WEIGHTS = ['purchase' => 3, 'wishlist' => 2, 'view' => 1];

    /**
     * "Recommended for you": score unseen books by how much the user's purchases,
     * wishlist and views point at their category and author.
     */
    public function forUser(?User $user, int $limit = 8): Collection
    {
        if (! $user) {
            return $this->bestSellers($limit);
        }

        $signals = collect()
            ->merge($this->purchasedBooks($user)->map(fn ($b) => [$b, self::WEIGHTS['purchase']]))
            ->merge($user->wishlist()->get()->map(fn ($b) => [$b, self::WEIGHTS['wishlist']]))
            ->merge($user->viewedBooks()->get()->map(fn ($b) => [$b, self::WEIGHTS['view']]));

        if ($signals->isEmpty()) {
            return $this->bestSellers($limit);
        }

        $categoryScore = [];
        $authorScore = [];
        foreach ($signals as [$book, $weight]) {
            $categoryScore[$book->category_id] = ($categoryScore[$book->category_id] ?? 0) + $weight;
            $authorScore[$book->author] = ($authorScore[$book->author] ?? 0) + $weight;
        }

        $exclude = $this->purchasedBooks($user)->pluck('id')->merge($user->wishlist()->pluck('books.id'))->unique();

        $picks = Book::active()->with('category')
            ->where('stock', '>', 0)
            ->whereNotIn('id', $exclude)
            ->where(fn ($q) => $q->whereIn('category_id', array_keys($categoryScore))->orWhereIn('author', array_keys($authorScore)))
            ->get()
            ->sortByDesc(fn (Book $b) => ($categoryScore[$b->category_id] ?? 0)
                + 2 * ($authorScore[$b->author] ?? 0)
                + $b->rating_avg / 5)
            ->take($limit)
            ->values();

        return $picks->count() >= $limit ? $picks : $picks->merge($this->bestSellers($limit - $picks->count(), $exclude->merge($picks->pluck('id'))->all()));
    }

    /** "Customers also bought": books that appear in the same (non-cancelled) orders as this one. */
    public function alsoBought(Book $book, int $limit = 6): Collection
    {
        $ids = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', '!=', 'cancelled')
            ->whereIn('order_items.order_id', OrderItem::select('order_id')->where('book_id', $book->id))
            ->where('order_items.book_id', '!=', $book->id)
            ->whereNotNull('order_items.book_id')
            ->groupBy('order_items.book_id')
            ->orderByDesc(DB::raw('count(*)'))
            ->limit($limit)
            ->pluck('order_items.book_id');

        $books = Book::active()->with('category')->whereIn('id', $ids)->get()
            ->sortBy(fn ($b) => $ids->search($b->id))->values();

        if ($books->count() < $limit) {
            $books = $books->merge(Book::active()->with('category')
                ->where('category_id', $book->category_id)
                ->whereNotIn('id', $books->pluck('id')->push($book->id))
                ->orderByDesc('rating_avg')->limit($limit - $books->count())->get());
        }

        return $books;
    }

    public function bestSellers(int $limit = 8, array $exclude = []): Collection
    {
        return Book::active()->with('category')->whereNotIn('id', $exclude)
            ->orderByDesc('sales_count')->orderByDesc('rating_avg')->limit($limit)->get();
    }

    private function purchasedBooks(User $user): Collection
    {
        return Book::whereIn('id', OrderItem::select('book_id')
            ->whereIn('order_id', $user->orders()->where('status', '!=', 'cancelled')->select('id')))->get();
    }
}
