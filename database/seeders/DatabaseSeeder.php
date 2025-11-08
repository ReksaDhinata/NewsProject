<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

    //    Category::create([
    //     'name' => 'Web Development',
    //     'slug' => 'web-development'
    //    ]);

    //    Post::create([
    //     'title' => 'Judul Artikel 1',
    //     'author_id' => 1,
    //     'category_id' => 1,
    //     'slug' => 'judul-artikel-1',
    //     'body' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quod, quodquam. Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quod,'
    //    ]);
    
    $this->call([CategorySeeder::class, UserSeeder::class]);
    Post::factory(100)->recycle([
        Category::all(),
        User::all()
    ])->create();

    }
}
