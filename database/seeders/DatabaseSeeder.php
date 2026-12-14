<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            TagSeeder::class,
        ]);

        if (app()->environment(['local', 'testing'])) {
            $this->call([
                UserSeeder::class,
                PostSeeder::class,
                CommentSeeder::class,
                FavoriteSeeder::class,
            ]);
        }
    }
}
