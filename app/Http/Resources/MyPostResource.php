<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MyPostResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'excerpt' => $this->excerpt,

            'body' => $this->when(
                ! $request->routeIs('api.my-posts.index'),
                $this->body
            ),

            'category_id' => $this->category_id,
            'featured_image' => $this->featured_image,
            'status' => $this->status->value,
            'allow_comments' => $this->allow_comments,

            'tag_ids' => $this->whenLoaded(
                'tags',
                fn () => $this->tags->pluck('id')->values()
            ),

            'author' => new AuthorResource(
                $this->whenLoaded('author')
            ),

            'category' => new CategoryResource(
                $this->whenLoaded('category')
            ),

            'tags' => TagResource::collection(
                $this->whenLoaded('tags')
            ),

            'comments_count' => $this->whenCounted('comments'),

            'published_at' => $this->published_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
