<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MarketplaceAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_payment_page_requires_the_order_token(): void
    {
        $order = $this->makeOrder();

        $this->get(route('checkout.pay', $order->order_number))->assertForbidden();
        $this->get(route('checkout.pay', [$order->order_number, 'token' => $order->download_token]))
            ->assertOk();
    }

    public function test_seller_can_only_view_orders_they_own(): void
    {
        $seller = User::factory()->create(['role' => 'seller']);
        $otherSeller = User::factory()->create(['role' => 'seller']);
        $ownOrder = $this->makeOrder(['seller_id' => $seller->id]);
        $otherOrder = $this->makeOrder(['seller_id' => $otherSeller->id]);

        $this->actingAs($seller)
            ->get(route('seller.orders.show', $otherOrder->order_number))
            ->assertForbidden();

        $this->get(route('seller.orders.show', $ownOrder->order_number))->assertOk();
    }

    public function test_guest_download_needs_a_valid_token_and_confirmed_payment(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('private/test-product.pdf', 'sample document');
        $category = Category::create(['name' => 'Digital', 'slug' => 'digital']);
        $service = Service::create([
            'category_id' => $category->id,
            'title' => 'Test download',
            'slug' => 'test-download',
            'price' => 5,
            'price_type' => 'fixed',
            'delivery_time' => 'Instant',
            'featured_image' => 'placeholder.jpg',
            'document_path' => 'private/test-product.pdf',
            'document_original_name' => 'product.pdf',
            'is_digital_download' => true,
            'description' => 'Test product',
            'status' => 'active',
        ]);
        $order = $this->makeOrder([
            'service_id' => $service->id,
            'payment_status' => 'awaiting_payment',
        ]);

        $url = route('checkout.download', $order->order_number);
        $this->get($url.'?token=invalid')->assertForbidden();

        $order->update(['payment_status' => 'confirmed', 'status' => 'paid']);
        $this->get($url.'?token='.$order->download_token)->assertOk();
    }

    private function makeOrder(array $attributes = []): Order
    {
        return Order::create(array_merge([
            'guest_name' => 'Guest Buyer',
            'guest_email' => 'buyer@example.test',
            'amount' => 5,
            'payment_method' => 'usdt',
            'payment_network' => 'trc20',
            'payment_address' => 'TTestWallet',
            'payment_amount_usdt' => 5,
            'payment_status' => 'awaiting_payment',
            'status' => 'pending',
        ], $attributes));
    }
}
