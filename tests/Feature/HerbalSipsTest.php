<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HerbalSipsTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_pages_render_with_seeded_catalog(): void
    {
        $this->seed();

        $this->get('/')->assertOk()
            ->assertSee('A calmer cup, thoughtfully blended.')
            ->assertSee('Shop by Category')
            ->assertSee('New In')
            ->assertSee('Moon Garden');

        $this->get('/products')->assertOk()
            ->assertSee('All Teas')
            ->assertSee('Moon Garden')
            ->assertSee('Clear Morning')
            ->assertSee('Golden Hour')
            ->assertSee('Quiet Meadow');

        $product = Product::first();
        $this->get('/products/'.$product->id)->assertOk()
            ->assertSee($product->name)
            ->assertSee('Add to Cart');

        $this->get('/about')->assertOk()->assertSee('Our Story');
        $this->get('/contact')->assertOk()->assertSee('hello@herbalsips.test');
    }

    public function test_product_filters_and_sorting_work(): void
    {
        $this->seed();
        $sleepCategory = Category::where('name', 'Sleep & Unwind')->firstOrFail();

        $this->get('/products?q=Moon')->assertOk()
            ->assertSee('Moon Garden')
            ->assertDontSee('Golden Hour');

        $this->get('/products?category='.$sleepCategory->id)->assertOk()
            ->assertSee('Moon Garden')
            ->assertDontSee('Clear Morning');

        $this->get('/products?benefit=Focus+%26+Energize')->assertOk()
            ->assertSee('Clear Morning')
            ->assertDontSee('Moon Garden');

        $this->get('/products?price=under-250')->assertOk()
            ->assertSee('Golden Hour')
            ->assertDontSee('Quiet Meadow');
    }

    public function test_customer_cart_wishlist_and_cod_checkout_flow(): void
    {
        $this->seed();
        $user = User::factory()->create();
        $product = Product::where('name', 'Moon Garden')->firstOrFail();

        $this->actingAs($user)
            ->post('/wishlist/'.$product->id)
            ->assertRedirect();

        $this->actingAs($user)->get('/wishlist')->assertOk()->assertSee('Moon Garden');

        $this->actingAs($user)
            ->post('/cart/add/'.$product->id, ['quantity' => 2])
            ->assertRedirect();

        $this->actingAs($user)->get('/cart')->assertOk()->assertSee('Moon Garden')->assertSee('500');

        $this->actingAs($user)
            ->post('/checkout', [
                'phone' => '9800000000',
                'address' => 'Lalitpur, Nepal',
                'payment_method' => 'cod',
            ])
            ->assertRedirect('/profile');

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'payment_method' => 'cod',
            'total' => 500,
        ]);
        $this->assertEquals(28, $product->fresh()->stock);
    }

    public function test_esewa_checkout_renders_auto_redirect_and_manual_fallback(): void
    {
        $this->seed();
        $user = User::factory()->create();
        $product = Product::where('name', 'Moon Garden')->firstOrFail();

        $this->actingAs($user)->post('/cart/add/'.$product->id, ['quantity' => 1]);

        $this->actingAs($user)
            ->post('/checkout', [
                'phone' => '9800000000',
                'address' => 'Lalitpur, Nepal',
                'payment_method' => 'esewa',
            ])
            ->assertOk()
            ->assertSee('action="https://rc-epay.esewa.com.np/api/epay/main/v2/form"', false)
            ->assertSee('Continue to eSewa')
            ->assertSee("document.getElementById('esewa-redirect-form').submit();", false);
    }

    public function test_admin_routes_require_admin_and_render_for_admin(): void
    {
        $this->seed();
        $customer = User::factory()->create();
        $admin = User::where('email', 'admin@herbalsips.test')->firstOrFail();

        $this->actingAs($customer)->get('/admin')->assertForbidden();

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Admin Dashboard');
        $this->actingAs($admin)->get('/admin/products')->assertOk()->assertSee('Moon Garden');
        $this->actingAs($admin)->get('/admin/categories')->assertOk()->assertSee('Sleep & Unwind');
        $this->actingAs($admin)->get('/admin/orders')->assertOk();
        $this->actingAs($admin)->get('/admin/users')->assertOk()->assertSee('admin@herbalsips.test');
    }
}
