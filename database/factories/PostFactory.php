<?php

namespace Database\Factories;

use App\Enums\PostStatus;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PostFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(6);

        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'title' => $title,
            'slug' => Str::slug($title) . '-' . Str::random(8),
            'excerpt' => fake()->paragraph(),
            'body' => fake()->paragraphs(5, true),
            'featured_image' => null,
            'status' => PostStatus::Draft,
            'allow_comments' => true,
            'published_at' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => PostStatus::Published,
            'published_at' => now(),
        ]);
    }

    public function archived(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => PostStatus::Archived,
            'published_at' => now()->subMonth(),
        ]);
    }

    public function withoutComments(): static
    {
        return $this->state(fn (array $attributes) => [
            'allow_comments' => false,
        ]);
    }
}
