<?php

namespace Database\Seeders;

use App\Enums\PostStatus;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::query()->orderBy('id')->firstOrFail();

        $articles = [
            [
                'title' => 'Understanding Laravel Eloquent Query Scopes',
                'category' => 'code-examples',
                'tags' => ['laravel', 'php'],
                'excerpt' => 'Learn how to simplify reusable database queries using Eloquent local scopes.',
                'body' => <<<'MARKDOWN'
## What are Eloquent Query Scopes?

Query scopes allow developers to define reusable query constraints
directly within an Eloquent model.

Instead of repeating the same conditions throughout your application,
you can define a local scope.

## Creating a Local Scope

```php
public function scopePublished(Builder $query): Builder
{
    return $query
        ->where('status', 'published')
        ->where('published_at', '<=', now());
}
```

## Using the Scope

```php
$posts = Post::published()
    ->latest('published_at')
    ->get();
```

## Benefits

- Reduces duplicate code.
- Improves readability.
- Centralizes query logic.
- Makes queries easier to maintain.

Query scopes are particularly useful for filtering records by
status, ownership, dates, and visibility.
MARKDOWN,
            ],
            [
                'title' => 'Understanding Computed Properties in Vue 3',
                'category' => 'tutorials',
                'tags' => ['vuejs', 'javascript'],
                'excerpt' => 'Learn how computed properties simplify reactive data in the Vue 3 Composition API.',
                'body' => <<<'MARKDOWN'
## What is a Computed Property?

A computed property derives a value from reactive data.

Vue automatically tracks its reactive dependencies and caches
the result until those dependencies change.

## Example

```vue
<script setup>
import { ref, computed } from 'vue'

const price = ref(25)
const quantity = ref(4)

const total = computed(() => {
    return price.value * quantity.value
})
</script>

<template>
    <p>Total: ${{ total }}</p>
</template>
```

## When Should You Use Computed?

Use computed properties when a value depends on other reactive
values, such as:

- Shopping cart totals.
- Filtered lists.
- Form completion status.
- Calculated financial values.

Unlike a watcher, a computed property is primarily intended
to derive a value rather than perform a side effect.
MARKDOWN,
            ],
            [
                'title' => 'Getting Started with Nuxt File-Based Routing',
                'category' => 'tutorials',
                'tags' => ['nuxt', 'vuejs', 'typescript'],
                'excerpt' => 'Understand how Nuxt automatically generates application routes from your pages directory.',
                'body' => <<<'MARKDOWN'
## File-Based Routing

Nuxt automatically creates application routes based on the
files located inside the app/pages directory.

## Basic Routes

```text
app/pages/
├── index.vue
├── about.vue
└── blog/
    ├── index.vue
    └── [slug].vue
```

This generates the following routes:

- /
- /about
- /blog
- /blog/:slug

## Dynamic Routes

The file named [slug].vue creates a dynamic route.

You can access the route parameter using useRoute().

```vue
<script setup lang="ts">
const route = useRoute()

const slug = computed(() => route.params.slug)
</script>

<template>
    <h1>{{ slug }}</h1>
</template>
```

## Why Use File-Based Routing?

It reduces manual route configuration and provides a consistent
directory structure for organizing application pages.
MARKDOWN,
            ],
        ];

        foreach ($articles as $article) {
            $category = Category::query()
                ->where('slug', $article['category'])
                ->firstOrFail();

            $post = Post::firstOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'user_id' => $author->id,
                    'category_id' => $category->id,
                    'title' => $article['title'],
                    'excerpt' => $article['excerpt'],
                    'body' => $article['body'],
                    'status' => PostStatus::Published,
                    'allow_comments' => true,
                    'published_at' => now(),
                ]
            );

            if ($post->wasRecentlyCreated) {
                $tagIds = Tag::query()
                    ->whereIn('slug', $article['tags'])
                    ->pluck('id');

                $post->tags()->sync($tagIds);
            }
        }
    }
}
