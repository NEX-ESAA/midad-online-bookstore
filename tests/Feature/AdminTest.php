<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::where('email', 'admin@antika.test')->first();
    }

    public function test_every_admin_page_renders_for_the_super_admin(): void
    {
        $this->actingAs($this->admin());
        $book = Book::first();
        $category = Category::first();
        $order = Order::first();
        $pages = [
            route('admin.dashboard'), route('admin.books.index'), route('admin.books.create'), route('admin.books.edit', $book),
            route('admin.categories.index'), route('admin.categories.create'), route('admin.categories.edit', $category),
            route('admin.inventory.index'), route('admin.inventory.index', ['filter' => 'out']), route('admin.inventory.index', ['filter' => 'all']),
            route('admin.orders.index'), route('admin.orders.index', ['status' => 'shipped']), route('admin.orders.show', $order),
            route('admin.customers.index'), route('admin.reviews.index'), route('admin.reviews.index', ['status' => 'all']),
            route('role-permession.roles.index'), route('role-permession.users.index'),
        ];
        foreach ($pages as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_customers_cannot_open_the_admin_panel(): void
    {
        $this->actingAs(User::where('email', 'customer@antika.test')->first());
        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('role-permession.roles.index'))->assertForbidden();
        $this->post(route('multira.translations.update', ['categories', 'name']))->assertForbidden();
        $this->get(route('dashboard'))->assertRedirect(route('orders.index'));
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->post(route('multira.translations.update', ['categories', 'name']))->assertRedirect(route('login'));
    }

    public function test_roles_limit_what_staff_can_do(): void
    {
        $this->actingAs(User::where('email', 'inventory@antika.test')->first());
        $this->get(route('admin.inventory.index'))->assertOk();
        $this->get(route('admin.books.index'))->assertOk();
        $this->get(route('admin.orders.index'))->assertForbidden();
        $this->get(route('admin.customers.index'))->assertForbidden();

        $this->actingAs(User::where('email', 'support@antika.test')->first());
        $this->get(route('admin.orders.index'))->assertOk();
        $this->get(route('admin.reviews.index'))->assertOk();
        $this->get(route('admin.inventory.index'))->assertForbidden();
        $this->get(route('admin.books.create'))->assertForbidden();
    }

    public function test_create_and_update_book_with_cover_upload(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());
        $data = [
            'title' => 'كتاب تجريبي', 'author' => 'مؤلف', 'isbn' => '978-0-306-40615-7', 'category_id' => Category::first()->id,
            'price' => 55, 'stock' => 10, 'low_stock_threshold' => 3, 'language' => 'ar', 'is_active' => 1,
            'cover_file' => UploadedFile::fake()->image('cover.jpg', 400, 600),
        ];
        $this->post(route('admin.books.store'), $data)->assertRedirect(route('admin.books.index'));
        $book = Book::where('isbn', '9780306406157')->firstOrFail();
        Storage::disk('public')->assertExists($book->cover);
        $this->assertStringContainsString('/storage/covers/', $book->coverUrl());

        $this->get(route('books.index', ['q' => 'كتاب تجريبي']))->assertSee('كتاب تجريبي');

        $this->put(route('admin.books.update', $book), array_merge($data, ['price' => 60, 'cover_file' => null]))->assertRedirect();
        $this->assertEquals(60, $book->fresh()->price);

        $this->post(route('admin.books.store'), ['isbn' => '123'] + $data)->assertSessionHasErrors('isbn');
    }

    public function test_book_with_orders_is_hidden_not_deleted(): void
    {
        $this->actingAs($this->admin());
        $sold = Book::where('sales_count', '>', 0)->first();
        $this->delete(route('admin.books.destroy', $sold));
        $this->assertFalse($sold->fresh()->is_active);
    }

    public function test_category_crud_and_protection(): void
    {
        $this->actingAs($this->admin());
        $this->post(route('admin.categories.store'), ['name' => 'فلسفة', 'name_en' => 'Philosophy', 'icon' => 'default', 'color' => '#334455', 'is_active' => 1])
            ->assertRedirect(route('admin.categories.index'));
        $category = Category::where('slug', 'philosophy')->firstOrFail();
        $this->assertSame('Philosophy', $category->getTranslation('name', 'en'));

        $this->delete(route('admin.categories.destroy', Category::has('books')->first()))->assertSessionHas('error');
        $this->delete(route('admin.categories.destroy', $category))->assertSessionHas('success');
        $this->assertModelMissing($category);
    }

    public function test_inventory_update_and_low_stock_alert(): void
    {
        $this->actingAs($this->admin());
        $book = Book::where('stock', '>', 20)->first();
        $this->patch(route('admin.inventory.update', $book), ['stock' => 2, 'low_stock_threshold' => 5])->assertSessionHas('success');
        $this->get(route('admin.inventory.index'))->assertSee($book->title);
        $this->get(route('admin.dashboard'))->assertSee($book->title);
    }

    public function test_order_status_flow(): void
    {
        $this->actingAs($this->admin());
        $order = Order::where('status', 'processing')->where('payment_method', 'cod')->first();
        $item = $order->items()->first();
        $stock = $item->book->stock;

        $this->patch(route('admin.orders.status', $order), ['status' => 'delivered'])->assertSessionHas('error'); // cannot skip shipping
        $this->patch(route('admin.orders.status', $order), ['status' => 'shipped'])->assertSessionHas('success');
        $this->assertNotNull($order->fresh()->shipped_at);
        $this->patch(route('admin.orders.status', $order), ['status' => 'delivered'])->assertSessionHas('success');
        $order->refresh();
        $this->assertSame('delivered', $order->status);
        $this->assertSame('paid', $order->payment_status, 'cash is collected on delivery');
        $this->patch(route('admin.orders.status', $order), ['status' => 'cancelled'])->assertSessionHas('error');
        $this->assertSame($stock, $item->book->fresh()->stock);

        $other = Order::where('status', 'shipped')->first();
        $otherItem = $other->items()->first();
        $before = $otherItem->book->stock;
        $this->patch(route('admin.orders.status', $other), ['status' => 'cancelled'])->assertSessionHas('success');
        $this->assertSame($before + $otherItem->quantity, $otherItem->book->fresh()->stock);
    }

    public function test_review_moderation_updates_rating(): void
    {
        $this->actingAs($this->admin());
        $review = Review::where('is_approved', false)->first();
        $count = $review->book->rating_count;
        $this->patch(route('admin.reviews.approve', $review))->assertSessionHas('success');
        $this->assertSame($count + 1, $review->book->fresh()->rating_count);
        $this->delete(route('admin.reviews.destroy', $review));
        $this->assertSame($count, $review->book->fresh()->rating_count);
    }

    public function test_customer_deactivation(): void
    {
        $this->actingAs($this->admin());
        $customer = User::where('email', 'customer@antika.test')->first();
        $this->patch(route('admin.customers.toggle', $customer));
        $this->assertFalse($customer->fresh()->is_active);
        $this->patch(route('admin.customers.toggle', $this->admin()))->assertSessionHas('error');
        $this->assertTrue($this->admin()->is_active);
    }
}
