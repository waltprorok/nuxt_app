<?php

namespace Tests\Feature;

use App\Enums\PostStatus;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MyPostTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_manage_articles(): void
    {
        $this->getJson('/api/my-posts')
            ->assertUnauthorized();
    }

    public function test_user_can_only_list_their_own_articles(): void
    {
        $user = User::factory()->create();

        Post::factory()
            ->count(3)
            ->for($user, 'author')
            ->create();

        Post::factory()
            ->count(2)
            ->create();

        $this->actingAs($user, 'web')
            ->getJson('/api/my-posts')
            ->assertOk()
            ->assertJsonCount(3, 'data');
    }

    public function test_user_can_create_an_article(): void
    {
        $user = User::factory()->create();

        $category = Category::factory()->create();

        $tag = Tag::factory()->create();

        $response = $this->actingAs($user, 'web')
            ->postJson('/api/my-posts', [
                'title' => 'Getting Started with Laravel',
                'category_id' => $category->id,
                'excerpt' => 'A Laravel tutorial.',
                'body' => '## Introduction to Laravel',
                'status' => 'draft',
                'allow_comments' => true,
                'tag_ids' => [$tag->id],
            ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.status', 'draft')
            ->assertJsonPath(
                'data.slug',
                'getting-started-with-laravel'
            );

        $this->assertDatabaseHas('posts', [
            'user_id' => $user->id,
            'title' => 'Getting Started with Laravel',
            'status' => 'draft',
        ]);

        $this->assertDatabaseHas('post_tag', [
            'post_id' => $response->json('data.id'),
            'tag_id' => $tag->id,
        ]);
    }

    public function test_user_can_publish_their_article(): void
    {
        $user = User::factory()->create();

        $post = Post::factory()
            ->for($user, 'author')
            ->create();

        $this->actingAs($user, 'web')
            ->putJson("/api/my-posts/{$post->id}", [
                'title' => $post->title,
                'category_id' => $post->category_id,
                'excerpt' => $post->excerpt,
                'body' => $post->body,
                'status' => 'published',
                'allow_comments' => true,
                'tag_ids' => [],
            ])
            ->assertOk()
            ->assertJsonPath('data.status', 'published');

        $post->refresh();

        $this->assertEquals(
            PostStatus::Published,
            $post->status
        );

        $this->assertNotNull($post->published_at);
    }

    public function test_user_cannot_view_another_users_article(): void
    {
        $user = User::factory()->create();

        $post = Post::factory()->create();

        $this->actingAs($user, 'web')
            ->getJson("/api/my-posts/{$post->id}")
            ->assertForbidden();
    }

    public function test_user_cannot_update_another_users_article(): void
    {
        $user = User::factory()->create();

        $post = Post::factory()->create();

        $this->actingAs($user, 'web')
            ->putJson("/api/my-posts/{$post->id}", [
                'title' => 'Unauthorized Update',
            ])
            ->assertForbidden();
    }

    public function test_user_cannot_delete_another_users_article(): void
    {
        $user = User::factory()->create();

        $post = Post::factory()->create();

        $this->actingAs($user, 'web')
            ->deleteJson("/api/my-posts/{$post->id}")
            ->assertForbidden();
    }

    public function test_user_can_delete_their_own_article(): void
    {
        $user = User::factory()->create();

        $post = Post::factory()
            ->for($user, 'author')
            ->create();

        $this->actingAs($user, 'web')
            ->deleteJson("/api/my-posts/{$post->id}")
            ->assertNoContent();

        $this->assertSoftDeleted('posts', [
            'id' => $post->id,
        ]);
    }

    public function test_article_requires_valid_data(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'web')
            ->postJson('/api/my-posts', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'title',
                'category_id',
                'body',
                'status',
                'allow_comments',
                'tag_ids',
            ]);
    }
}
