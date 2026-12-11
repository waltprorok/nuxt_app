<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Tutorials' => 'Step-by-step development tutorials.',
            'Troubleshooting' => 'Solutions to common development problems.',
            'Development Tips' => 'Practical tips for software developers.',
            'Best Practices' => 'Maintainable and secure development practices.',
            'Code Examples' => 'Reusable code snippets and examples.',
            'Architecture' => 'Application design and architecture.',
            'DevOps' => 'Deployment, infrastructure and automation.',
        ];

        foreach ($categories as $name => $description) {
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'description' => $description,
                    'is_active' => true,
                ]
            );
        }
    }
}
