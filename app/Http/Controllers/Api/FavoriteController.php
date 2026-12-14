<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class FavoriteController extends Controller
{
    public function index(
        Request $request
    ): AnonymousResourceCollection {
        $validated = $request->validate([
            'per_page' => [
                'nullable',
                'integer',
                'min:1',
                'max:50',
            ],
        ]);

        $posts = $request->user()
            ->favorites()
            ->published()
            ->whereHas(
                'category',
                fn ($query) => $query->active()
            )
            ->with([
                'author',
                'category',
                'tags',
            ])
            ->withCount([
                'comments' => fn ($query) => $query->published(),
            ])
            ->orderByPivot('created_at', 'desc')
            ->orderByDesc('posts.id')
            ->paginate($validated['per_page'] ?? 12)
            ->withQueryString();

        return PostResource::collection($posts);
    }

    public function show(
        Request $request,
        Post $post
    ): JsonResponse {
        $this->ensurePublicPost($post);

        $isFavorite = $request->user()
            ->favorites()
            ->where('posts.id', $post->id)
            ->exists();

        return response()->json([
            'is_favorite' => $isFavorite,
        ]);
    }

    public function store(
        Request $request,
        Post $post
    ): JsonResponse {
        $this->ensurePublicPost($post);

        $request->user()
            ->favorites()
            ->syncWithoutDetaching([$post->id]);

        return response()->json([
            'message' => 'Article added to favorites.',
            'is_favorite' => true,
        ]);
    }

    public function destroy(
        Request $request,
        Post $post
    ): JsonResponse {
        $request->user()
            ->favorites()
            ->detach($post->id);

        return response()->json([
            'message' => 'Article removed from favorites.',
            'is_favorite' => false,
        ]);
    }

    private function ensurePublicPost(Post $post): void
    {
        abort_unless(
            Post::query()
                ->published()
                ->whereKey($post->id)
                ->whereHas(
                    'category',
                    fn ($query) => $query->active()
                )
                ->exists(),
            404
        );
    }
}
