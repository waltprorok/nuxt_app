<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            'Laravel',
            'PHP',
            'Vue.js',
            'Nuxt',
            'Filament',
            'Livewire',
            'JavaScript',
            'TypeScript',
            'Tailwind CSS',
            'MySQL',
            'SQLite',
            'REST API',
            'Authentication',
            'Sanctum',
            'Git',
            'Docker',
            'AWS',
            'DigitalOcean',
            'Testing',
            'SEO',
            'SSR',
            'Security',
            'Performance',
            'Accessibility',
        ];

        foreach ($tags as $name) {
            Tag::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }
    }
}
