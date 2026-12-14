<?php

namespace App\Http\Requests;

use App\Enums\PostStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can(
            'update',
            $this->route('post')
        ) ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')
                    ->where('is_active', true),
            ],

            'excerpt' => [
                'nullable',
                'string',
                'max:500',
            ],

            'body' => [
                'required',
                'string',
                'max:100000',
            ],

            'status' => [
                'required',
                Rule::enum(PostStatus::class),
            ],

            'allow_comments' => [
                'required',
                'boolean',
            ],

            'tag_ids' => [
                'present',
                'array',
                'max:10',
            ],

            'tag_ids.*' => [
                'integer',
                'distinct',
                'exists:tags,id',
            ],
        ];
    }
}
