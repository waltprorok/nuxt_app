<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class FavoriteSeeder extends Seeder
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

        foreach ($users as $user) {
            $postIds = Post::query()
                ->published()
                ->where('user_id', '!=', $user->id)
                ->whereIn('user_id', $users->modelKeys())
                ->whereHas(
                    'category',
                    fn ($query) => $query->active()
                )
                ->inRandomOrder()
                ->limit(4)
                ->pluck('id')
                ->all();

            $user->favorites()
                ->syncWithoutDetaching($postIds);
        }
    }
}
