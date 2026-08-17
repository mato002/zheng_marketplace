<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Country;
use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BulkActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_bulk_hide_pages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $pages = Page::query()->create([
            'title' => 'About',
            'slug' => 'about',
            'content' => 'About us',
            'is_active' => true,
        ]);
        $second = Page::query()->create([
            'title' => 'Terms',
            'slug' => 'terms',
            'content' => 'Terms',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.bulk', 'pages'), [
            'action' => 'hide',
            'ids' => [$pages->id, $second->id],
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertFalse($pages->fresh()->is_active);
        $this->assertFalse($second->fresh()->is_active);
    }

    public function test_admin_can_bulk_publish_services(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::query()->create([
            'name' => 'KYC',
            'slug' => 'kyc',
            'is_active' => true,
        ]);
        $service = \App\Models\Service::query()->create([
            'category_id' => $category->id,
            'title' => 'Hidden Service',
            'slug' => 'hidden-service',
            'price' => 25,
            'price_type' => 'fixed',
            'delivery_time' => '1 day',
            'featured_image' => 'services/test.jpg',
            'description' => 'Test',
            'status' => 'archived',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.bulk', 'services'), [
            'action' => 'publish',
            'ids' => [$service->id],
        ]);

        $response->assertRedirect();
        $this->assertSame('active', $service->fresh()->status);
    }

    public function test_admin_can_bulk_publish_countries(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $first = Country::query()->create([
            'name' => 'Albania',
            'iso_code' => 'AL',
            'is_active' => false,
        ]);

        $second = Country::query()->create([
            'name' => 'Algeria',
            'iso_code' => 'DZ',
            'is_active' => false,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.bulk', 'countries'), [
            'action' => 'publish',
            'ids' => [$first->id, $second->id],
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertSame(1, (int) $first->fresh()->is_active);
        $this->assertSame(1, (int) $second->fresh()->is_active);
    }
}
