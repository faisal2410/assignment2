<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function categories(){
        return view('frontend.categories.index');
    }

    public function category($slug){
           $category = Category::with(['posts' => function($q){
                        $q->latest();
                    }])->where('slug', $slug)->firstOrFail();

    // Popular posts in this category
    $popularPosts = $category->posts()->orderByDesc('id')->take(5)->get();

    // Subcategories if exists
    $subcategories = $category->children;
        return view('frontend.categories.category', compact('category', 'popularPosts', 'subcategories'));
    }
}
