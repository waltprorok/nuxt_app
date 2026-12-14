<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'post_id' => $this->post_id,
            'parent_id' => $this->parent_id,
            'body' => $this->body,

            'author' => new AuthorResource(
                $this->whenLoaded('author')
            ),

            'replies' => CommentResource::collection(
                $this->whenLoaded('replies')
            ),

            'replies_count' => $this->whenCounted('replies'),

            'is_edited' => $this->updated_at->gt(
                $this->created_at
            ),

            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
