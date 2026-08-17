<?php

namespace Tests\Feature\Admin;

use App\Models\BuyRequest;
use App\Models\Category;
use App\Models\Service;
use App\Models\User;
use App\Support\AdminVisibility;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VisibilityToggleTest extends TestCase
{
    use RefreshDatabase;

    public function test_visibility_helper_toggles_status(): void
    {
        $this->assertSame('archived', AdminVisibility::toggleActiveStatus('active'));
        $this->assertSame('active', AdminVisibility::toggleActiveStatus('archived'));
        $this->assertTrue(AdminVisibility::isPublishedStatus('active'));
        $this->assertFalse(AdminVisibility::isPublishedStatus('archived'));
    }

    public function test_admin_can_unpublish_service_from_index(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::query()->create([
            'name' => 'Test Category',
            'slug' => 'test-category',
            'is_active' => true,
        ]);
        $service = Service::query()->create([
            'category_id' => $category->id,
            'title' => 'Test Service',
            'slug' => 'test-service',
            'price' => 10,
            'price_type' => 'fixed',
            'delivery_time' => '1 day',
            'featured_image' => 'services/test.jpg',
            'description' => 'Test description',
            'status' => 'active',
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.services.visibility', $service));

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertSame('archived', $service->fresh()->status);
    }

    public function test_admin_can_publish_buy_request_from_index(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::query()->create([
            'name' => 'Exchange',
            'slug' => 'exchange',
            'is_active' => true,
        ]);
        $buyRequest = BuyRequest::query()->create([
            'category_id' => $category->id,
            'title' => 'Need accounts',
            'description' => 'Looking for verified accounts.',
            'status' => 'archived',
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.buy-requests.visibility', $buyRequest));

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertSame('active', $buyRequest->fresh()->status);
    }
}
