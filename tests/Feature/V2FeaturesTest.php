<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class V2FeaturesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function checkoutPayload(): array
    {
        return ['customer_name' => 'Coupon Buyer', 'phone' => '01788888888',
            'address' => 'House 9, Mirpur', 'district' => 'Dhaka', 'payment_method' => 'cod'];
    }

    public function test_coupon_welcome10_applies_percent_discount(): void
    {
        $p = Product::where('slug', 'pure-blossom-honey')->first(); // 700
        $this->post('/cart/add', ['product_id' => $p->id, 'quantity' => 2]); // subtotal 1400
        $this->post('/checkout/coupon', ['code' => 'WELCOME10'])->assertSessionHas('success');
        $this->post('/checkout', $this->checkoutPayload())->assertRedirect();
        $order = Order::first();
        $this->assertSame('WELCOME10', $order->coupon_code);
        $this->assertSame(140, $order->discount); // 10% of 1400
        $this->assertSame(1400 - 140 + 70, $order->total); // Dhaka fee 70 (1260 < 2000)
    }

    public function test_invalid_coupon_is_rejected(): void
    {
        $p = Product::first();
        $this->post('/cart/add', ['product_id' => $p->id, 'quantity' => 1]);
        $this->post('/checkout/coupon', ['code' => 'NOPE123'])->assertSessionHas('error');
        $this->assertNull(session('coupon_code'));
    }

    public function test_flat_coupon_requires_min_subtotal(): void
    {
        $p = Product::where('slug', 'pure-blossom-honey')->first(); // 700 < 1500 min
        $this->post('/cart/add', ['product_id' => $p->id, 'quantity' => 1]);
        $this->post('/checkout/coupon', ['code' => 'KHANTI150'])->assertSessionHas('error');
        $this->post('/cart/add', ['product_id' => $p->id, 'quantity' => 2]); // now 2100
        $this->post('/checkout/coupon', ['code' => 'KHANTI150'])->assertSessionHas('success');
    }

    public function test_out_of_stock_product_cannot_be_added(): void
    {
        $p = Product::where('slug', 'mixed-nuts-honey-bar')->first(); // stock 0 in seed
        $this->assertSame(0, $p->stock);
        $this->post('/cart/add', ['product_id' => $p->id, 'quantity' => 1])->assertSessionHas('error');
        $this->assertEmpty(session('cart', []));
    }

    public function test_order_decrements_stock_and_increments_sold_count(): void
    {
        $p = Product::where('slug', 'pure-blossom-honey')->first();
        $before = $p->stock; $soldBefore = $p->sold_count;
        $this->post('/cart/add', ['product_id' => $p->id, 'quantity' => 3]);
        $this->post('/checkout', $this->checkoutPayload())->assertRedirect();
        $p->refresh();
        $this->assertSame($before - 3, $p->stock);
        $this->assertSame($soldBefore + 3, $p->sold_count);
    }

    public function test_wishlist_requires_login_and_toggles(): void
    {
        $p = Product::first();
        $this->post('/wishlist/'.$p->slug)->assertRedirect('/login');
        $user = User::where('phone', '01700000002')->first();
        $this->actingAs($user)->post('/wishlist/'.$p->slug)->assertSessionHas('success');
        $this->assertTrue($user->wishlist()->where('products.id', $p->id)->exists());
        $this->get('/account/wishlist')->assertOk()->assertSee($p->name);
        $this->actingAs($user)->post('/wishlist/'.$p->slug);
        $this->assertFalse($user->wishlist()->where('products.id', $p->id)->exists());
    }

    public function test_recently_viewed_appears_on_home(): void
    {
        $p = Product::where('slug', 'ajwa-dates')->first();
        $this->get('/product/'.$p->slug)->assertOk();
        $this->get('/')->assertOk()->assertSee('Recently Viewed')->assertSee($p->name);
    }

    public function test_free_shipping_progress_shows_on_cart(): void
    {
        $p = Product::where('slug', 'premium-medjool-dates')->first(); // 2200 >= 2000
        $this->post('/cart/add', ['product_id' => $p->id, 'quantity' => 1]);
        $this->get('/cart')->assertOk()->assertSee('FREE delivery');
    }

    public function test_admin_dashboard_low_stock_and_order_search(): void
    {
        $admin = User::where('email', 'admin@khantibazar.com')->first();
        $this->actingAs($admin)->get('/admin')->assertOk()
            ->assertSee('Low Stock')->assertSee('Ajwa Dates');
        // create an order then search for it
        $p = Product::first();
        $this->post('/cart/add', ['product_id' => $p->id, 'quantity' => 1]);
        $this->post('/checkout', $this->checkoutPayload());
        $order = Order::first();
        $this->actingAs($admin)->get('/admin/orders?q='.$order->order_number)
            ->assertOk()->assertSee($order->order_number);
        $this->actingAs($admin)->get('/admin/orders?status=delivered')
            ->assertOk()->assertDontSee($order->order_number);
    }

    public function test_product_page_has_faq_schema_and_low_stock_badge(): void
    {
        $p = Product::where('slug', 'ajwa-dates')->first(); // stock 8
        $this->get('/product/'.$p->slug)->assertOk()
            ->assertSee('FAQPage', false)
            ->assertSee('only 8 left', false);
        $this->get('/shop')->assertOk()->assertSee('Only 8 left', false);
    }
}
