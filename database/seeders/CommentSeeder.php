<?php

namespace Database\Seeders;

use App\Enums\CommentStatus;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::query()
            ->whereIn('email', [
                'alex@example.com',
                'sarah@example.com',
                'james@example.com',
                'emily@example.com',
                'michael@example.com',
            ])
            ->get();

        if ($users->count() < 2) {
            return;
        }

        $comments = [
            'Great explanation. The code examples made this much easier to understand.',

            'I recently encountered a similar issue in one of my applications. This was helpful.',

            'Thanks for including a practical example instead of just explaining the theory.',

            'This is a useful reference. I will be bookmarking this article.',

            'I appreciate the explanation of why this approach is useful.',

            'This is something I have been wanting to learn more about.',

            'The examples are straightforward and easy to follow.',

            'This helped clarify a concept I have struggled with in the past.',
        ];

        $replies = [
            'Glad you found it helpful!',

            'Thanks for the feedback. I appreciate it.',

            'Happy to hear that the example was useful.',

            'Thanks for reading and contributing to the discussion.',
        ];

        $posts = Post::query()
            ->published()
            ->where('allow_comments', true)
            ->whereIn('user_id', $users->modelKeys())
            ->get();

        foreach ($posts as $post) {
            $commenters = $users
                ->where('id', '!=', $post->user_id)
                ->values();

            foreach ($commenters->random(2) as $commenter) {
                $comment = Comment::firstOrCreate(
                    [
                        'post_id' => $post->id,
                        'user_id' => $commenter->id,
                        'parent_id' => null,
                    ],
                    [
                        'body' => fake()->randomElement($comments),
                        'status' => CommentStatus::Published,
                    ]
                );

                if (fake()->boolean(30)) {
                    Comment::firstOrCreate(
                        [
                            'post_id' => $post->id,
                            'user_id' => $post->user_id,
                            'parent_id' => $comment->id,
                        ],
                        [
                            'body' => fake()->randomElement($replies),
                            'status' => CommentStatus::Published,
                        ]
                    );
                }
            }
        }
    }
}
