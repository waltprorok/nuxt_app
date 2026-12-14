<?php

namespace App\Services;

use App\Enums\PostStatus;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PostService
{
    public function create(User $user, array $data): Post
    {
        return DB::transaction(function () use ($user, $data) {
            $tagIds = $data['tag_ids'] ?? [];

            $attributes = Arr::except($data, ['tag_ids']);

            $attributes['slug'] = $this->generateUniqueSlug(
                $data['title']
            );

            $attributes['published_at'] =
                $data['status'] === PostStatus::Published->value
                    ? now()
                    : null;

            $post = $user->posts()->create($attributes);

            $post->tags()->sync($tagIds);

            return $post->load([
                'author',
                'category',
                'tags',
            ]);
        });
    }

    public function update(Post $post, array $data): Post
    {
        return DB::transaction(function () use ($post, $data) {
            $tagIds = $data['tag_ids'] ?? [];

            $attributes = Arr::except($data, ['tag_ids']);

            $attributes['published_at'] = match ($data['status']) {
                PostStatus::Published->value =>
                    $post->published_at ?? now(),

                PostStatus::Draft->value => null,

                PostStatus::Archived->value =>
                $post->published_at,

                default => $post->published_at,
            };

            $post->update($attributes);

            $post->tags()->sync($tagIds);

            return $post->load([
                'author',
                'category',
                'tags',
            ]);
        });
    }

    public function delete(Post $post): void
    {
        $post->delete();
    }

    private function generateUniqueSlug(string $title): string
    {
        $baseSlug = Str::limit(
            Str::slug($title),
            230,
            ''
        );

        if ($baseSlug === '') {
            $baseSlug = 'article';
        }

        $slug = $baseSlug;

        $counter = 2;

        while (
        Post::withTrashed()
            ->where('slug', $slug)
            ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";

            $counter++;
        }

        return $slug;
    }
}
