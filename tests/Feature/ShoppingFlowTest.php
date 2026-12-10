<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Order;
use App\Models\User;
use App\Support\DemoPayment;
use App\Support\Recommender;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShoppingFlowTest extends TestCase
{
    use RefreshDatabase;

    private function customer(): User
    {
        return User::where('email', 'customer@antika.test')->first();
    }

    private function inStockBook(int $minStock = 5): Book
    {
        return Book::where('stock', '>=', $minStock)->where('price', '<', 3000)->firstOrFail();
    }

    public function test_cart_add_update_remove_and_stock_cap(): void
    {
        $book = $this->inStockBook();

        $this->post(route('cart.store', $book), ['quantity' => 2])->assertSessionHas('success');
        $this->assertSame([$book->id => 2], session('cart'));

        $this->patch(route('cart.update', $book), ['quantity' => 4]);
        $this->assertSame(4, session('cart')[$book->id]);

        $this->get(route('cart.index'))->assertOk()->assertSee($book->title);

        // Can never hold more than the stock.
        $book->update(['stock' => 3]);
        $this->patch(route('cart.update', $book), ['quantity' => 9])->assertSessionHas('error');
        $this->assertSame(3, session('cart')[$book->id]);

        $this->delete(route('cart.destroy', $book));
        $this->assertSame([], session('cart'));
    }

    public function test_out_of_stock_book_cannot_be_added(): void
    {
        $book = $this->inStockBook();
        $book->update(['stock' => 0]);
        $this->post(route('cart.store', $book))->assertSessionHas('error');
        $this->assertEmpty(session('cart', []));
    }

    public function test_checkout_requires_login(): void
    {
        $this->get(route('checkout.create'))->assertRedirect(route('login'));
    }

    public function test_cash_on_delivery_checkout_creates_order_and_reduces_stock(): void
    {
        $user = $this->customer();
        $book = $this->inStockBook();
        $stock = $book->stock;

        $this->actingAs($user)->post(route('cart.store', $book), ['quantity' => 2]);
        $this->get(route('checkout.create'))->assertOk()->assertSee($book->title);

        $response = $this->post(route('checkout.store'), [
            'address_id' => $user->addresses()->first()->id,
            'payment_method' => 'cod',
        ]);

        $order = Order::latest('id')->first();
        $response->assertRedirect(route('orders.show', $order));
        $this->assertSame('processing', $order->status);
        $this->assertSame('pending', $order->payment_status);
        $this->assertEquals(2 * $book->price, $order->subtotal);
        $this->assertEquals($order->subtotal + $order->shipping, $order->total);
        $this->assertSame($stock - 2, $book->fresh()->stock);
        $this->assertEmpty(session('cart', []));

        $this->get(route('orders.index'))->assertOk()->assertSee($order->number);
        $this->get(route('orders.show', $order))->assertOk()->assertSee($book->title);
    }

    public function test_checkout_with_new_address_saves_it(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post(route('cart.store', $this->inStockBook()));
        $this->post(route('checkout.store'), [
            'recipient' => 'علي', 'phone' => '0944555555', 'city' => 'حلب', 'street' => 'شارع بارون 1',
            'save_address' => 1, 'payment_method' => 'cod',
        ])->assertRedirect();

        $this->assertSame('حلب', Order::latest('id')->first()->ship_city);
        $this->assertDatabaseHas('addresses', ['user_id' => $user->id, 'city' => 'حلب', 'is_default' => true]);
    }

    public function test_checkout_fails_cleanly_when_stock_ran_out(): void
    {
        $user = $this->customer();
        $book = $this->inStockBook();
        $this->actingAs($user)->post(route('cart.store', $book), ['quantity' => 3]);
        $book->update(['stock' => 1]); // someone else bought it meanwhile

        $this->post(route('checkout.store'), ['address_id' => $user->addresses()->first()->id, 'payment_method' => 'cod'])
            ->assertSessionHasErrors('cart');
        $this->assertSame(1, $book->fresh()->stock);
    }

    public function test_card_payment_success_and_decline(): void
    {
        $user = $this->customer();
        $this->actingAs($user)->post(route('cart.store', $this->inStockBook()));
        $this->post(route('checkout.store'), ['address_id' => $user->addresses()->first()->id, 'payment_method' => 'card']);
        $order = Order::latest('id')->first();
        $this->assertSame('pending', $order->payment_status);

        $this->get(route('payments.create', $order))->assertOk()->assertSee('4242');

        $card = ['card_name' => 'Sara', 'card_expiry' => now()->addYear()->format('m/y'), 'card_cvc' => '123'];
        $this->post(route('payments.store', $order), $card + ['card_number' => DemoPayment::DECLINE_CARD])->assertSessionHasErrors('card_number');
        $this->post(route('payments.store', $order), $card + ['card_number' => '1234 5678 9012 3456'])->assertSessionHasErrors('card_number');
        // A form that fails validation keeps the name for re-display, never the card number or CVC.
        $this->post(route('payments.store', $order), ['card_name' => 'Sara', 'card_number' => '4242424242424242', 'card_cvc' => '123'])->assertSessionHasErrors('card_expiry');
        $this->assertSame('Sara', session('_old_input.card_name'));
        $this->assertNull(session('_old_input.card_number'));
        $this->assertNull(session('_old_input.card_cvc'));
        $this->assertSame('pending', $order->fresh()->payment_status);

        $this->post(route('payments.store', $order), $card + ['card_number' => '4242 4242 4242 4242'])->assertRedirect(route('orders.show', $order));
        $order->refresh();
        $this->assertSame('paid', $order->payment_status);
        $this->assertSame('4242', $order->card_last4);
        $this->assertStringStartsWith('DEMO-', $order->payment_reference);

        // A paid order cannot be paid again.
        $this->get(route('payments.create', $order))->assertRedirect(route('orders.show', $order));
    }

    public function test_expired_card_is_rejected(): void
    {
        $result = app(DemoPayment::class)->charge('4242424242424242', '01/20', '123');
        $this->assertFalse($result['ok']);
        $this->assertSame('expired', $result['error']);
    }

    public function test_customer_cannot_see_or_pay_another_customers_order(): void
    {
        $order = Order::where('user_id', '!=', $this->customer()->id)->first();
        $this->actingAs($this->customer());
        $this->get(route('orders.show', $order))->assertNotFound();
        $this->get(route('payments.create', $order))->assertNotFound();
        $this->post(route('orders.cancel', $order))->assertNotFound();
    }

    public function test_customer_can_cancel_processing_order_and_stock_returns(): void
    {
        $user = $this->customer();
        $book = $this->inStockBook();
        $this->actingAs($user)->post(route('cart.store', $book), ['quantity' => 2]);
        $this->post(route('checkout.store'), ['address_id' => $user->addresses()->first()->id, 'payment_method' => 'cod']);
        $order = Order::latest('id')->first();
        $stockAfterOrder = $book->fresh()->stock;

        $this->post(route('orders.cancel', $order))->assertSessionHas('success');
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame($stockAfterOrder + 2, $book->fresh()->stock);

        $shipped = $user->orders()->where('status', 'shipped')->first();
        $this->post(route('orders.cancel', $shipped))->assertSessionHas('error');
        $this->assertSame('shipped', $shipped->fresh()->status);
    }

    public function test_wishlist_toggle(): void
    {
        $user = User::factory()->create();
        $book = $this->inStockBook();
        $this->actingAs($user)->post(route('wishlist.toggle', $book));
        $this->assertTrue($user->wishlist()->whereKey($book->id)->exists());
        $this->get(route('wishlist.index'))->assertOk()->assertSee($book->title);
        $this->post(route('wishlist.toggle', $book));
        $this->assertFalse($user->wishlist()->whereKey($book->id)->exists());
    }

    public function test_only_buyers_of_delivered_books_can_review_and_reviews_need_approval(): void
    {
        $user = $this->customer();
        $delivered = Book::where('title', 'بين القصرين')->first(); // delivered to the demo customer, not yet reviewed
        $notBought = Book::where('title', 'Fluid Mechanics')->first();

        $this->actingAs($user)->post(route('reviews.store', $notBought), ['rating' => 5])->assertForbidden();

        $before = $delivered->fresh()->rating_count;
        $this->post(route('reviews.store', $delivered), ['rating' => 4, 'comment' => 'رائعة'])->assertSessionHas('success');
        $this->assertDatabaseHas('reviews', ['user_id' => $user->id, 'book_id' => $delivered->id, 'is_approved' => false]);
        $this->assertSame($before, $delivered->fresh()->rating_count, 'pending reviews do not count');
    }

    public function test_addresses_crud_and_ownership(): void
    {
        $user = $this->customer();
        $this->actingAs($user)->post(route('addresses.store'), ['recipient' => 'سارة', 'phone' => '0933000000', 'city' => 'دمشق', 'street' => 'شارع 1', 'is_default' => 1])
            ->assertRedirect(route('addresses.index'));
        $address = $user->addresses()->where('street', 'شارع 1')->first();
        $this->assertTrue($address->is_default);
        $this->assertSame(1, $user->addresses()->where('is_default', true)->count());

        $other = User::where('email', 'mohammed@example.com')->first()->addresses()->first();
        $this->get(route('addresses.edit', $other))->assertNotFound();
        $this->delete(route('addresses.destroy', $other))->assertNotFound();

        $this->delete(route('addresses.destroy', $address))->assertRedirect();
        $this->assertSame(1, $user->addresses()->where('is_default', true)->count(), 'another address becomes default');
    }

    public function test_recommendations(): void
    {
        $recommender = app(Recommender::class);
        $user = $this->customer();

        $picks = $recommender->forUser($user, 8);
        $this->assertCount(8, $picks);
        $bought = $user->orders()->where('status', '!=', 'cancelled')->with('items')->get()->flatMap->items->pluck('book_id');
        $this->assertEmpty($picks->pluck('id')->intersect($bought), 'never recommends books already bought');
        // Every pick shares a category or author with something the user bought, saved or viewed.
        $signals = Book::whereIn('id', $bought)->get()->concat($user->wishlist)->concat($user->viewedBooks);
        foreach ($picks as $pick) {
            $this->assertTrue($signals->contains(fn ($b) => $b->category_id === $pick->category_id || $b->author === $pick->author), $pick->title);
        }
        // Two Naguib Mahfouz novels were delivered, so his third novel ranks first (author weight x2).
        $this->assertSame('اللص والكلاب', $picks->first()->title);

        $clean = Book::where('title', 'Clean Code')->first();
        $also = $recommender->alsoBought($clean, 4);
        $this->assertNotContains($clean->id, $also->pluck('id'));
        $this->assertContains('The Pragmatic Programmer', $also->pluck('title')); // bought together by the demo customer

        $this->actingAs($user)->get(route('home'))->assertOk()->assertSee('مقترحة لك');
    }

    public function test_deactivated_customer_cannot_log_in(): void
    {
        $user = User::where('email', 'mohammed@example.com')->first();
        $user->forceFill(['is_active' => false])->save();
        $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
