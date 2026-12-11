<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TagResource;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TagController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $tags = Tag::query()
            ->withCount([
                'posts' => fn (Builder $query) => $query
                    ->published()
                    ->whereHas(
                        'category',
                        fn (Builder $query) => $query->active()
                    ),
            ])
            ->orderBy('name')
            ->get();

        return TagResource::collection($tags);
    }
}
