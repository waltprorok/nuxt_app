<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FavoriteTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_favorites(): void
    {
        $this->getJson('/api/favorites')
            ->assertUnauthorized();
    }

    public function test_guest_cannot_add_favorite(): void
    {
        $post = Post::factory()->published()->create();

        $this->postJson("/api/favorites/{$post->id}")
            ->assertUnauthorized();
    }

    public function test_user_can_add_favorite(): void
    {
        $user = User::factory()->create();

        $post = Post::factory()->published()->create();

        $this->actingAs($user, 'web')
            ->postJson("/api/favorites/{$post->id}")
            ->assertOk()
            ->assertJsonPath('is_favorite', true);

        $this->assertDatabaseHas('favorites', [
            'user_id' => $user->id,
            'post_id' => $post->id,
        ]);
    }

    public function test_user_cannot_add_duplicate_favorites(): void
    {
        $user = User::factory()->create();

        $post = Post::factory()->published()->create();

        $this->actingAs($user, 'web');

        $this->postJson("/api/favorites/{$post->id}")
            ->assertOk();

        $this->postJson("/api/favorites/{$post->id}")
            ->assertOk();

        $this->assertDatabaseCount('favorites', 1);
    }

    public function test_user_can_remove_favorite(): void
    {
        $user = User::factory()->create();

        $post = Post::factory()->published()->create();

        $user->favorites()->attach($post->id);

        $this->actingAs($user, 'web')
            ->deleteJson("/api/favorites/{$post->id}")
            ->assertOk()
            ->assertJsonPath('is_favorite', false);

        $this->assertDatabaseMissing('favorites', [
            'user_id' => $user->id,
            'post_id' => $post->id,
        ]);
    }

    public function test_user_can_check_favorite_status(): void
    {
        $user = User::factory()->create();

        $post = Post::factory()->published()->create();

        $this->actingAs($user, 'web');

        $this->getJson("/api/favorites/{$post->id}")
            ->assertOk()
            ->assertJsonPath('is_favorite', false);

        $user->favorites()->attach($post->id);

        $this->getJson("/api/favorites/{$post->id}")
            ->assertOk()
            ->assertJsonPath('is_favorite', true);
    }

    public function test_user_can_list_own_favorites(): void
    {
        $user = User::factory()->create();

        $posts = Post::factory()
            ->published()
            ->count(3)
            ->create();

        $user->favorites()->attach($posts->modelKeys());

        $this->actingAs($user, 'web')
            ->getJson('/api/favorites')
            ->assertOk()
            ->assertJsonCount(3, 'data');
    }

    public function test_user_cannot_see_another_users_favorites(): void
    {
        $user = User::factory()->create();

        $otherUser = User::factory()->create();

        $post = Post::factory()->published()->create();

        $otherUser->favorites()->attach($post->id);

        $this->actingAs($user, 'web')
            ->getJson('/api/favorites')
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }

    public function test_user_cannot_remove_another_users_favorite(): void
    {
        $user = User::factory()->create();

        $otherUser = User::factory()->create();

        $post = Post::factory()->published()->create();

        $otherUser->favorites()->attach($post->id);

        $this->actingAs($user, 'web')
            ->deleteJson("/api/favorites/{$post->id}")
            ->assertOk();

        $this->assertDatabaseHas('favorites', [
            'user_id' => $otherUser->id,
            'post_id' => $post->id,
        ]);
    }

    public function test_user_cannot_favorite_draft_article(): void
    {
        $user = User::factory()->create();

        $post = Post::factory()->create([
            'status' => 'draft',
            'published_at' => null,
        ]);

        $this->actingAs($user, 'web')
            ->postJson("/api/favorites/{$post->id}")
            ->assertNotFound();
    }

    public function test_unpublished_articles_are_hidden_from_favorites(): void
    {
        $user = User::factory()->create();

        $post = Post::factory()->published()->create();

        $user->favorites()->attach($post->id);

        $post->update([
            'status' => 'archived',
        ]);

        $this->actingAs($user, 'web')
            ->getJson('/api/favorites')
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }
}
