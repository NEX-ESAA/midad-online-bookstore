<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Order;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/** Reviews come only from delivered orders, like real ones. About one in eight waits for moderation. */
class ReviewSeeder extends Seeder
{
    private const COMMENTS = [
        5 => ['كتاب رائع، من أفضل ما قرأت هذا العام.', 'أنصح به بشدة، الطبعة ممتازة والتوصيل كان سريعاً.', 'مرجع لا غنى عنه، استفدت منه كثيراً في دراستي.', 'أسلوب ممتع وأفكار عميقة، يستحق القراءة أكثر من مرة.', 'وصل الكتاب بحالة ممتازة وتغليف جيد.'],
        4 => ['كتاب جيد جداً، لكن بعض الفصول طويلة.', 'محتوى قيّم، كنت أتمنى أمثلة أكثر.', 'قراءة ممتعة، والسعر مناسب.', 'جيد كمرجع، والترجمة واضحة.'],
        3 => ['لا بأس به، توقعت أكثر.', 'الفكرة جيدة لكن الأسلوب ممل أحياناً.', 'مفيد لكن ليس للمبتدئين.'],
        2 => ['الطبعة ورقها خفيف، والمحتوى عادي.'],
    ];

    public function run(): void
    {
        mt_srand(7);
        $demo = User::where('email', 'customer@antika.test')->value('id');

        $items = DB::table('order_items')->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', 'delivered')
            ->select('orders.user_id', 'order_items.book_id', 'orders.delivered_at')
            ->get()->unique(fn ($row) => $row->user_id.'-'.$row->book_id);

        foreach ($items as $i => $row) {
            // Leave two of the demo customer's delivered books unreviewed so the review form can be shown.
            if ($row->user_id === $demo && in_array(Book::find($row->book_id)?->title, ['بين القصرين', 'The Pragmatic Programmer'])) {
                continue;
            }
            $rating = [5, 5, 5, 4, 4, 4, 3, 5, 4, 2][mt_rand(0, 9)];
            $comments = self::COMMENTS[$rating];
            $review = Review::withoutEvents(fn () => Review::create([
                'user_id' => $row->user_id,
                'book_id' => $row->book_id,
                'rating' => $rating,
                'comment' => $comments[mt_rand(0, count($comments) - 1)],
                'is_approved' => $i % 8 !== 3,
            ]));
            $review->forceFill(['created_at' => $row->delivered_at, 'updated_at' => $row->delivered_at])->saveQuietly();
        }

        Book::all()->each->refreshRating();

        // Browsing history and a wishlist for the demo customer feed "recommended for you".
        $user = User::find($demo);
        $user->wishlist()->attach(Book::whereIn('title', ['Introduction to Algorithms', 'Artificial Intelligence: A Modern Approach', 'ثلاثية غرناطة'])->pluck('id'));
        foreach (Book::whereIn('title', ['Operating System Concepts', 'Structure and Interpretation of Computer Programs', 'ساق البامبو', 'Zero to One'])->get() as $book) {
            DB::table('book_views')->insert(['user_id' => $demo, 'book_id' => $book->id, 'views' => mt_rand(1, 4), 'viewed_at' => now()->subDays(mt_rand(0, 5))]);
        }
    }
}
