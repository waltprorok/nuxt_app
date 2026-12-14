<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\UpdateCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\Post;
use App\Services\CommentService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function __construct(
        private readonly CommentService $commentService
    ) {}

    public function index(
        Request $request,
        Post $post
    ): AnonymousResourceCollection {
        $this->ensurePublicPost($post);

        $validated = $request->validate([
            'per_page' => [
                'nullable',
                'integer',
                'min:1',
                'max:50',
            ],
        ]);

        $comments = $post->comments()
            ->published()
            ->topLevel()
            ->with([
                'author',
                'replies' => fn ($query) => $query
                    ->published()
                    ->with('author')
                    ->oldest()
                    ->orderBy('id'),
            ])
            ->withCount([
                'replies' => fn ($query) => $query->published(),
            ])
            ->latest()
            ->orderByDesc('id')
            ->paginate($validated['per_page'] ?? 10)
            ->withQueryString();

        return CommentResource::collection($comments);
    }

    public function store(
        StoreCommentRequest $request,
        Post $post
    ): JsonResponse {
        $this->ensurePublicPost($post);

        $comment = $this->commentService->create(
            $request->user(),
            $post,
            $request->validated()
        );

        return (new CommentResource($comment))
            ->response()
            ->setStatusCode(201);
    }

    public function update(
        UpdateCommentRequest $request,
        Comment $comment
    ): CommentResource {
        $comment = $this->commentService->update(
            $comment,
            $request->validated()
        );

        return new CommentResource($comment);
    }

    public function destroy(Comment $comment): Response
    {
        Gate::authorize('delete', $comment);

        $this->commentService->delete($comment);

        return response()->noContent();
    }

    private function ensurePublicPost(Post $post): void
    {
        abort_unless(
            Post::query()
                ->published()
                ->whereKey($post->id)
                ->whereHas(
                    'category',
                    fn (Builder $query) => $query->active()
                )
                ->exists(),
            404
        );
    }
}
