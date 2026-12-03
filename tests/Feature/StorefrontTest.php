<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_home_shop_and_product_pages_load(): void
    {
        $this->get('/')->assertOk()->assertSee('খাঁটিবাজার');
        $this->get('/shop')->assertOk();
        $p = Product::first();
        $this->get('/product/'.$p->slug)->assertOk()->assertSee($p->name);
        $this->get('/sitemap.xml')->assertOk();
        $this->get('/track')->assertOk();
    }

    public function test_guest_can_order_and_track_it(): void
    {
        $p = Product::first();
        $this->post('/cart/add', ['product_id' => $p->id, 'quantity' => 1])->assertRedirect('/cart');
        $this->post('/checkout', [
            'customer_name' => 'Test Buyer', 'phone' => '01799999999',
            'address' => 'House 1, Uttara', 'district' => 'Dhaka', 'payment_method' => 'cod',
        ])->assertRedirect();
        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertSame($p->price + 70, $order->total); // Dhaka delivery fee 70 under free-shipping threshold (or 0 if price >= 2000)
        $this->get('/track/order/'.$order->order_number)->assertOk()->assertSee('Order Placed');
    }

    public function test_customer_login_and_admin_guard(): void
    {
        $this->post('/login', ['phone' => '01700000002', 'password' => 'Customer@123'])->assertRedirect('/account');
        $this->get('/account')->assertOk();
        $this->get('/admin')->assertRedirect('/admin/login'); // customer is not admin

        $admin = User::where('email', 'admin@khantibazar.com')->first();
        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Dashboard');
    }

    public function test_wrong_password_is_rejected(): void
    {
        $this->post('/login', ['phone' => '01700000002', 'password' => 'nope-nope'])
            ->assertSessionHasErrors('phone');
        $this->assertGuest();
    }
}
