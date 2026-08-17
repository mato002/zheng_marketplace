<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\User;
use App\Support\LeadSpamGuard;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class LeadSpamTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Notification::fake();
    }

    public function test_contact_form_marks_repeat_name_submissions_as_spam(): void
    {
        Lead::query()->create([
            'inquiry_type' => 'question',
            'customer_name' => 'Robertacisy',
            'email' => 'first@example.com',
            'preferred_platform' => 'email',
            'contact_handle' => '@first',
            'message' => 'First message',
            'status' => 'new',
        ]);

        Lead::query()->create([
            'inquiry_type' => 'question',
            'customer_name' => 'Robertacisy',
            'email' => 'second@example.com',
            'preferred_platform' => 'discord',
            'contact_handle' => '@second',
            'message' => 'Second message',
            'status' => 'new',
        ]);

        $response = $this->post(route('contact.submit'), [
            'name' => 'Robertacisy',
            'email' => 'third@example.com',
            'contact_method' => 'email',
            'contact_details' => '@third',
            'message' => 'Third spam message',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('leads', [
            'customer_name' => 'Robertacisy',
            'email' => 'third@example.com',
            'status' => 'spam',
        ]);
    }

    public function test_honeypot_submission_is_silently_dropped(): void
    {
        $response = $this->post(route('contact.submit'), [
            'name' => 'Bot User',
            'email' => 'bot@example.com',
            'contact_method' => 'email',
            'contact_details' => '@bot',
            'message' => 'Spam payload',
            'website' => 'https://spam.example',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseCount('leads', 0);
    }

    public function test_admin_can_bulk_delete_leads(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $leads = collect(range(1, 3))->map(fn (int $i) => Lead::query()->create([
            'inquiry_type' => 'question',
            'customer_name' => 'Robertacisy',
            'email' => "spam{$i}@example.com",
            'preferred_platform' => 'email',
            'contact_handle' => "@spam{$i}",
            'message' => "Message {$i}",
            'status' => 'new',
        ]));

        $response = $this->actingAs($admin)->post(route('admin.bulk', 'leads'), [
            'action' => 'delete',
            'ids' => $leads->pluck('id')->all(),
        ]);

        $response->assertRedirect();
        $this->assertDatabaseCount('leads', 0);
    }

    public function test_admin_can_delete_all_leads_with_same_name(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $lead = Lead::query()->create([
            'inquiry_type' => 'question',
            'customer_name' => 'Robertacisy',
            'email' => 'one@example.com',
            'preferred_platform' => 'email',
            'contact_handle' => '@one',
            'message' => 'One',
            'status' => 'new',
        ]);

        Lead::query()->create([
            'inquiry_type' => 'question',
            'customer_name' => 'Robertacisy',
            'email' => 'two@example.com',
            'preferred_platform' => 'discord',
            'contact_handle' => '@two',
            'message' => 'Two',
            'status' => 'new',
        ]);

        Lead::query()->create([
            'inquiry_type' => 'question',
            'customer_name' => 'Legit User',
            'email' => 'legit@example.com',
            'preferred_platform' => 'email',
            'contact_handle' => '@legit',
            'message' => 'Real inquiry',
            'status' => 'new',
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.leads.duplicates.destroy', $lead));

        $response->assertRedirect();
        $this->assertDatabaseCount('leads', 1);
        $this->assertDatabaseHas('leads', ['customer_name' => 'Legit User']);
    }

    public function test_duplicate_count_helper_is_case_insensitive(): void
    {
        Lead::query()->create([
            'inquiry_type' => 'question',
            'customer_name' => 'Robertacisy',
            'email' => 'a@example.com',
            'preferred_platform' => 'email',
            'contact_handle' => '@a',
            'message' => 'A',
            'status' => 'new',
        ]);

        Lead::query()->create([
            'inquiry_type' => 'question',
            'customer_name' => '  robertacisy ',
            'email' => 'b@example.com',
            'preferred_platform' => 'email',
            'contact_handle' => '@b',
            'message' => 'B',
            'status' => 'new',
        ]);

        $this->assertSame(2, LeadSpamGuard::duplicateCountForName('ROBERTACISY'));
    }
}
