<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_blog_page_lists_only_published_posts(): void
    {
        Post::create([
            'title' => 'Artikel Terbit',
            'slug' => 'artikel-terbit',
            'short_description' => 'Ringkasan terbit',
            'description' => 'Isi artikel terbit yang cukup panjang.',
            'status' => 'published',
        ]);

        Post::create([
            'title' => 'Artikel Draft Rahasia',
            'slug' => 'artikel-draft-rahasia',
            'short_description' => 'Ringkasan draft',
            'description' => 'Isi artikel draft yang cukup panjang.',
            'status' => 'draft',
        ]);

        $this->get('/blog')
            ->assertOk()
            ->assertSee('Artikel Terbit')
            ->assertDontSee('Artikel Draft Rahasia');
    }

    public function test_blog_page_supports_search_filter_and_sorting(): void
    {
        $category = Category::create(['name' => 'Web App', 'slug' => 'web-app']);
        $tech = Technology::create(['name' => 'Laravel', 'slug' => 'laravel']);

        $matching = Post::create([
            'title' => 'Belajar Laravel Query',
            'slug' => 'belajar-laravel-query',
            'short_description' => 'Panduan filter',
            'description' => 'Pembahasan lengkap query builder.',
            'status' => 'published',
            'category_id' => $category->id,
        ]);
        $matching->technologies()->attach($tech->id);

        Post::create([
            'title' => 'Desain Antarmuka',
            'slug' => 'desain-antarmuka',
            'short_description' => 'Panduan UI',
            'description' => 'Pembahasan layout antarmuka.',
            'status' => 'published',
        ]);

        $this->get('/blog?search=Laravel&category=web-app&technology=laravel&sort=az')
            ->assertOk()
            ->assertSee('Belajar Laravel Query')
            ->assertDontSee('Desain Antarmuka');
    }

    public function test_blog_detail_opens_published_post_by_slug(): void
    {
        $post = Post::create([
            'title' => 'Detail Artikel Uji',
            'slug' => 'detail-artikel-uji',
            'short_description' => 'Ringkasan detail',
            'description' => 'Konten lengkap detail artikel uji.',
            'status' => 'published',
        ]);

        $this->get('/blog/'.$post->slug)
            ->assertOk()
            ->assertSee('Detail Artikel Uji');
    }

    public function test_draft_or_unknown_blog_slug_returns_404(): void
    {
        $draft = Post::create([
            'title' => 'Draft Tidak Publik',
            'slug' => 'draft-tidak-publik',
            'short_description' => 'Ringkasan',
            'description' => 'Isi draft tidak publik.',
            'status' => 'draft',
        ]);

        $this->get('/blog/'.$draft->slug)->assertNotFound();
        $this->get('/blog/slug-yang-tidak-ada')->assertNotFound();
    }

    public function test_public_navigation_hides_login_button_and_blog_shows_post_plus_to_login(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('Login');

        $this->get('/blog')
            ->assertOk()
            ->assertDontSee('Login')
            ->assertSee('post+')
            ->assertSee(route('login'), false);
    }

    public function test_admin_sees_post_plus_linking_to_create_post_on_blog_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/blog')
            ->assertOk()
            ->assertSee('post+')
            ->assertSee(route('posts.create'), false);
    }
}
