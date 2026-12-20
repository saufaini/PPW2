<?php

namespace Tests\Feature;

use App\Jobs\SendContactNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_contact_is_saved_and_notification_job_is_dispatched(): void
    {
        Queue::fake();

        $response = $this->post('/contact', [
            'name' => 'Pengunjung Uji',
            'email' => 'uji@example.com',
            'subject' => 'Tanya Portofolio',
            'message' => 'Halo, ini pesan uji dari feature test.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('contacts', [
            'email' => 'uji@example.com',
            'subject' => 'Tanya Portofolio',
        ]);

        Queue::assertPushedOn('notifications', SendContactNotification::class);
    }

    public function test_invalid_contact_is_rejected_with_validation_errors(): void
    {
        $response = $this->post('/contact', [
            'name' => '',
            'email' => 'bukan-email',
            'message' => 'pendek',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'message']);
        $this->assertDatabaseCount('contacts', 0);
    }

    public function test_contact_endpoint_is_rate_limited_after_three_requests(): void
    {
        Queue::fake();

        $payload = [
            'name' => 'Pengunjung Limit',
            'email' => 'limit@example.com',
            'subject' => 'Uji Rate Limit',
            'message' => 'Pesan uji rate limiter tiga kali per menit.',
        ];

        for ($i = 0; $i < 3; $i++) {
            $this->post('/contact', $payload)->assertRedirect();
        }

        $this->post('/contact', $payload)->assertStatus(429);
    }
}
