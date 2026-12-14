<?php

namespace App\Services;

use App\Enums\CommentStatus;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CommentService
{
    public function create(
        User $user,
        Post $post,
        array $data
    ): Comment {
        $comment = $post->comments()->create([
            'user_id' => $user->id,
            'parent_id' => $data['parent_id'] ?? null,
            'body' => $data['body'],
            'status' => CommentStatus::Published,
        ]);

        return $comment->load('author');
    }

    public function update(
        Comment $comment,
        array $data
    ): Comment {
        $comment->update([
            'body' => $data['body'],
        ]);

        return $comment->load('author');
    }

    public function delete(Comment $comment): void
    {
        DB::transaction(function () use ($comment) {
            $comment->replies()->delete();

            $comment->delete();
        });
    }
}
