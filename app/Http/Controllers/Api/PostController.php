<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PostController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'tag' => ['nullable', 'string', 'max:255'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $posts = Post::query()
            ->published()
            ->whereHas('category', fn (Builder $query) => $query->active())
            ->with([
                'author',
                'category',
                'tags',
            ])
            ->withCount([
                'comments' => fn (Builder $query) => $query->published(),
            ])
            ->when(
                $validated['search'] ?? null,
                function (Builder $query, string $search) {
                    $query->where(function (Builder $query) use ($search) {
                        $query->where('title', 'like', "%{$search}%")
                            ->orWhere('excerpt', 'like', "%{$search}%")
                            ->orWhere('body', 'like', "%{$search}%");
                    });
                }
            )
            ->when(
                $validated['category'] ?? null,
                function (Builder $query, string $category) {
                    $query->whereHas(
                        'category',
                        fn (Builder $query) => $query->where('slug', $category)
                    );
                }
            )
            ->when(
                $validated['tag'] ?? null,
                function (Builder $query, string $tag) {
                    $query->whereHas(
                        'tags',
                        fn (Builder $query) => $query->where('slug', $tag)
                    );
                }
            )
            ->latest('published_at')
            ->orderByDesc('id')
            ->paginate($validated['per_page'] ?? 12)
            ->withQueryString();

        return PostResource::collection($posts);
    }

    public function show(string $slug): PostResource
    {
        $post = Post::query()
            ->published()
            ->whereHas('category', fn (Builder $query) => $query->active())
            ->where('slug', $slug)
            ->with([
                'author',
                'category',
                'tags',
            ])
            ->withCount([
                'comments' => fn (Builder $query) => $query->published(),
            ])
            ->firstOrFail();

        return new PostResource($post);
    }
}
