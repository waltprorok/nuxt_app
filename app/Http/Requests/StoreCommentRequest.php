<?php

namespace App\Http\Requests;

use App\Models\Comment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $post = $this->route('post');

        return $this->user()?->can(
            'create',
            [Comment::class, $post]
        ) ?? false;
    }

    public function rules(): array
    {
        $post = $this->route('post');

        return [
            'body' => [
                'required',
                'string',
                'min:2',
                'max:10000',
            ],

            'parent_id' => [
                'nullable',
                'integer',

                Rule::exists('comments', 'id')
                    ->where('post_id', $post->id)
                    ->where('status', 'published')
                    ->whereNull('parent_id')
                    ->whereNull('deleted_at'),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'parent_id.exists' =>
                'You cannot reply to this comment.',
        ];
    }
}
