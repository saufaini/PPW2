<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_admin_routes(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/posts')->assertRedirect('/login');
        $this->get('/contacts')->assertRedirect('/login');
    }

    public function test_non_admin_user_receives_403_on_admin_routes(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->get('/dashboard')->assertForbidden();
        $this->actingAs($user)->get('/posts')->assertForbidden();
    }

    public function test_admin_can_access_dashboard_and_create_post(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create(['name' => 'Web App', 'slug' => 'web-app']);

        $this->actingAs($admin)->get('/dashboard')->assertOk();

        $response = $this->actingAs($admin)->post('/posts', [
            'title' => 'Postingan Dari Test',
            'short_description' => 'Ringkasan singkat dari test',
            'description' => 'Deskripsi lengkap postingan dari feature test.',
            'status' => 'published',
            'post_date' => '2026-12-20',
            'category_id' => $category->id,
        ]);

        $response->assertRedirect(route('posts.index'));
        $this->assertDatabaseHas('posts', [
            'title' => 'Postingan Dari Test',
            'short_description' => 'Ringkasan singkat dari test',
            'status' => 'published',
        ]);
    }
}
