<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categories')->insert([
            [
                'id' => 1,
                'parent_id' => null,
                'title' => 'Technology',
                'slug' => 'technology',
                'description' => 'All about technology and innovations',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'parent_id' => null,
                'title' => 'Lifestyle',
                'slug' => 'lifestyle',
                'description' => 'Daily life, habits, and lifestyle tips',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'parent_id' => null,
                'title' => 'Business',
                'slug' => 'business',
                'description' => 'Business news and entrepreneurship',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        DB::table('categories')->insert([
            [
                'parent_id' => 1,
                'title' => 'Programming',
                'slug' => 'programming',
                'description' => 'Articles about coding and software development',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'parent_id' => 1,
                'title' => 'AI & Machine Learning',
                'slug' => 'ai-machine-learning',
                'description' => 'Artificial Intelligence and ML related topics',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'parent_id' => 2,
                'title' => 'Health & Fitness',
                'slug' => 'health-fitness',
                'description' => 'Health, workout, and nutrition tips',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'parent_id' => 2,
                'title' => 'Travel',
                'slug' => 'travel',
                'description' => 'Travel guides and experiences',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
