<?php

namespace Tests\Feature;

use App\Enums\CommentStatus;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_read_comments(): void
    {
        $post = Post::factory()->published()->create();

        Comment::factory()
            ->count(3)
            ->for($post)
            ->create();

        $this->getJson(
            "/api/posts/{$post->slug}/comments"
        )
            ->assertOk()
            ->assertJsonCount(3, 'data');
    }

    public function test_guest_cannot_create_comment(): void
    {
        $post = Post::factory()->published()->create();

        $this->postJson(
            "/api/posts/{$post->slug}/comments",
            ['body' => 'Great article!']
        )->assertUnauthorized();
    }

    public function test_user_can_create_comment(): void
    {
        $user = User::factory()->create();

        $post = Post::factory()->published()->create();

        $this->actingAs($user, 'web')
            ->postJson(
                "/api/posts/{$post->slug}/comments",
                ['body' => 'Great article!']
            )
            ->assertCreated()
            ->assertJsonPath('data.body', 'Great article!')
            ->assertJsonPath('data.author.id', $user->id);

        $this->assertDatabaseHas('comments', [
            'post_id' => $post->id,
            'user_id' => $user->id,
            'body' => 'Great article!',
            'status' => 'published',
        ]);
    }

    public function test_user_can_reply_to_comment(): void
    {
        $user = User::factory()->create();

        $post = Post::factory()->published()->create();

        $comment = Comment::factory()
            ->for($post)
            ->create();

        $this->actingAs($user, 'web')
            ->postJson(
                "/api/posts/{$post->slug}/comments",
                [
                    'body' => 'Thanks for the explanation!',
                    'parent_id' => $comment->id,
                ]
            )
            ->assertCreated()
            ->assertJsonPath(
                'data.parent_id',
                $comment->id
            );
    }

    public function test_user_cannot_reply_to_comment_on_another_post(): void
    {
        $user = User::factory()->create();

        $post = Post::factory()->published()->create();

        $otherComment = Comment::factory()->create();

        $this->actingAs($user, 'web')
            ->postJson(
                "/api/posts/{$post->slug}/comments",
                [
                    'body' => 'Invalid reply.',
                    'parent_id' => $otherComment->id,
                ]
            )
            ->assertUnprocessable()
            ->assertJsonValidationErrors('parent_id');
    }

    public function test_user_cannot_reply_to_a_reply(): void
    {
        $user = User::factory()->create();

        $post = Post::factory()->published()->create();

        $parent = Comment::factory()
            ->for($post)
            ->create();

        $reply = Comment::factory()
            ->for($post)
            ->create([
                'parent_id' => $parent->id,
            ]);

        $this->actingAs($user, 'web')
            ->postJson(
                "/api/posts/{$post->slug}/comments",
                [
                    'body' => 'Nested reply.',
                    'parent_id' => $reply->id,
                ]
            )
            ->assertUnprocessable()
            ->assertJsonValidationErrors('parent_id');
    }

    public function test_user_can_update_own_comment(): void
    {
        $user = User::factory()->create();

        $comment = Comment::factory()
            ->for($user, 'author')
            ->create();

        $this->actingAs($user, 'web')
            ->putJson(
                "/api/comments/{$comment->id}",
                ['body' => 'Updated comment.']
            )
            ->assertOk()
            ->assertJsonPath(
                'data.body',
                'Updated comment.'
            );
    }

    public function test_user_cannot_update_another_users_comment(): void
    {
        $user = User::factory()->create();

        $comment = Comment::factory()->create();

        $this->actingAs($user, 'web')
            ->putJson(
                "/api/comments/{$comment->id}",
                ['body' => 'Unauthorized update.']
            )
            ->assertForbidden();
    }

    public function test_user_can_delete_own_comment(): void
    {
        $user = User::factory()->create();

        $comment = Comment::factory()
            ->for($user, 'author')
            ->create();

        $this->actingAs($user, 'web')
            ->deleteJson("/api/comments/{$comment->id}")
            ->assertNoContent();

        $this->assertSoftDeleted('comments', [
            'id' => $comment->id,
        ]);
    }

    public function test_user_cannot_delete_another_users_comment(): void
    {
        $user = User::factory()->create();

        $comment = Comment::factory()->create();

        $this->actingAs($user, 'web')
            ->deleteJson("/api/comments/{$comment->id}")
            ->assertForbidden();
    }

    public function test_user_cannot_comment_when_comments_are_disabled(): void
    {
        $user = User::factory()->create();

        $post = Post::factory()
            ->published()
            ->create([
                'allow_comments' => false,
            ]);

        $this->actingAs($user, 'web')
            ->postJson(
                "/api/posts/{$post->slug}/comments",
                ['body' => 'Comments are disabled.']
            )
            ->assertForbidden();
    }

    public function test_hidden_comments_are_not_public(): void
    {
        $post = Post::factory()->published()->create();

        Comment::factory()
            ->for($post)
            ->create([
                'status' => CommentStatus::Hidden,
            ]);

        $this->getJson(
            "/api/posts/{$post->slug}/comments"
        )
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }

    public function test_draft_article_comments_are_not_public(): void
    {
        $post = Post::factory()->create([
            'status' => 'draft',
            'published_at' => null,
        ]);

        $this->getJson(
            "/api/posts/{$post->slug}/comments"
        )->assertNotFound();
    }

    public function test_comment_requires_valid_body(): void
    {
        $user = User::factory()->create();

        $post = Post::factory()->published()->create();

        $this->actingAs($user, 'web')
            ->postJson(
                "/api/posts/{$post->slug}/comments",
                ['body' => '']
            )
            ->assertUnprocessable()
            ->assertJsonValidationErrors('body');
    }
}
