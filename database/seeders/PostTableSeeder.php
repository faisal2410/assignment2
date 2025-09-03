<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PostTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('posts')->insert([
            [
                'user_id' => 1,
                'category_id' => 1,
                'title' => 'Getting Started with Laravel',
                'slug' => Str::slug('Getting Started with Laravel'),
                'thumbnail' => 'thumbnails/laravel.png',
                'content' => 'This is a sample post about getting started with Laravel framework.',
                'status' => 'published',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 1,
                'category_id' => 2,
                'title' => 'Introduction to PHP OOP',
                'slug' => Str::slug('Introduction to PHP OOP'),
                'thumbnail' => 'thumbnails/php-oop.jpg',
                'content' => 'This post introduces the basics of Object-Oriented Programming in PHP.',
                'status' => 'draft',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 2,
                'category_id' => 3,
                'title' => 'Mastering Laravel Eloquent',
                'slug' => Str::slug('Mastering Laravel Eloquent'),
                'thumbnail' => 'thumbnails/eloquent.jpg',
                'content' => 'A deep dive into Laravel Eloquent ORM for database management.',
                'status' => 'published',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
