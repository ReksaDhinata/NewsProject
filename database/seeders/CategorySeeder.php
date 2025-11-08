<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Category::factory(3)->create();
        Category::create([
            'name' => 'Web Development',
            'slug' => 'web-development',
        ]);

         Category::create([
            'name' => 'Web Design',
            'slug' => 'web-design',
        ]);

         Category::create([
            'name' => 'Web Programming',
            'slug' => 'web-programming',
        ]);

         Category::create([
            'name' => 'UI UX',
            'slug' => 'ui-ux',
        ]);

         Category::create([
            'name' => 'Mobile Development',
            'slug' => 'mobile-development',
        ]);
    }
}
