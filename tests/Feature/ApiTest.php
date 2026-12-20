<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_posts_endpoint_returns_only_published_posts_json(): void
    {
        $category = Category::create(['name' => 'Web App', 'slug' => 'web-app']);

        Post::create([
            'title' => 'API Published Post',
            'slug' => 'api-published-post',
            'short_description' => 'Ringkasan API',
            'description' => 'Konten API published.',
            'status' => 'published',
            'category_id' => $category->id,
        ]);

        Post::create([
            'title' => 'API Draft Post',
            'slug' => 'api-draft-post',
            'short_description' => 'Ringkasan draft',
            'description' => 'Konten API draft.',
            'status' => 'draft',
            'category_id' => $category->id,
        ]);

        $this->getJson('/api/posts')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'api-published-post')
            ->assertJsonStructure([
                'data' => [
                    '*' => ['title', 'slug', 'summary', 'thumbnail', 'category', 'technologies'],
                ],
            ]);
    }

    public function test_post_detail_endpoint_finds_published_post_by_slug_and_hides_draft(): void
    {
        $published = Post::create([
            'title' => 'API Detail Post',
            'slug' => 'api-detail-post',
            'short_description' => 'Ringkasan',
            'description' => 'Konten detail.',
            'status' => 'published',
        ]);

        $draft = Post::create([
            'title' => 'API Secret Draft',
            'slug' => 'api-secret-draft',
            'short_description' => 'Ringkasan',
            'description' => 'Konten rahasia.',
            'status' => 'draft',
        ]);

        $this->getJson('/api/posts/'.$published->slug)
            ->assertOk()
            ->assertJsonPath('data.slug', $published->slug);

        $this->getJson('/api/posts/'.$draft->slug)->assertNotFound();
    }

    public function test_categories_endpoint_returns_json_with_published_counts(): void
    {
        $category = Category::create(['name' => 'Mobile App', 'slug' => 'mobile-app']);

        Post::create([
            'title' => 'Mobile Published',
            'slug' => 'mobile-published',
            'short_description' => 'Ringkasan',
            'description' => 'Konten mobile.',
            'status' => 'published',
            'category_id' => $category->id,
        ]);

        Post::create([
            'title' => 'Mobile Draft',
            'slug' => 'mobile-draft',
            'short_description' => 'Ringkasan',
            'description' => 'Konten draft.',
            'status' => 'draft',
            'category_id' => $category->id,
        ]);

        $this->getJson('/api/categories')
            ->assertOk()
            ->assertJsonPath('data.0.slug', 'mobile-app')
            ->assertJsonPath('data.0.posts_count', 1);
    }
}
