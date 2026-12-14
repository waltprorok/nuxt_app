<?php

namespace App\Http\Controllers\Api;

use App\Enums\PostStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Resources\MyPostResource;
use App\Models\Post;
use App\Services\PostService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class MyPostController extends Controller
{
    public function __construct(
        private readonly PostService $postService
    )
    {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', Post::class);

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::enum(PostStatus::class)],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $posts = $request->user()
            ->posts()
            ->with([
                'author',
                'category',
                'tags',
            ])
            ->withCount([
                'comments' => fn(Builder $query) => $query->published(),
            ])
            ->when(
                $validated['search'] ?? null,
                fn(Builder $query, string $search) => $query->where('title', 'like', "%{$search}%")
            )
            ->when(
                $validated['status'] ?? null,
                fn(Builder $query, string $status) => $query->where('status', $status)
            )
            ->latest('updated_at')
            ->orderByDesc('id')
            ->paginate($validated['per_page'] ?? 15)
            ->withQueryString();

        return MyPostResource::collection($posts);
    }

    public function store(StorePostRequest $request): JsonResponse
    {
        $post = $this->postService->create(
            $request->user(),
            $request->validated()
        );

        return (new MyPostResource($post))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Post $post): MyPostResource
    {
        Gate::authorize('view', $post);

        $post->load([
            'author',
            'category',
            'tags',
        ]);

        $post->loadCount([
            'comments' => fn(Builder $query) => $query->published(),
        ]);

        return new MyPostResource($post);
    }

    public function update(
        UpdatePostRequest $request,
        Post              $post
    ): MyPostResource
    {
        $post = $this->postService->update(
            $post,
            $request->validated()
        );

        return new MyPostResource($post);
    }

    public function destroy(Post $post): Response
    {
        Gate::authorize('delete', $post);

        $this->postService->delete($post);

        return response()->noContent();
    }
}
