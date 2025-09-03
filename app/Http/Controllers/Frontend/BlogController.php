<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Post;

class BlogController extends Controller
{
    public function index(){
        $categories = Category::withCount('posts')->get();
        $featuredPosts = Post::with('category')->latest()->take(3)->get();
        $recentPosts = Post::with('category')->latest()->paginate(6);
        return view('frontend.home.index', compact('categories', 'featuredPosts', 'recentPosts'));
    }
    public function show($slug){
        $post = Post::with('category')->where('slug', $slug)->firstOrFail();

        $relatedPosts = Post::where('category_id', $post->category_id)
                            ->where('id', '!=', $post->id)
                            ->latest()
                            ->take(2)
                            ->get();

        $popularPosts = Post::orderBy('id', 'desc')->take(3)->get();
        $categories = Category::withCount('posts')->get();
        return view('frontend.blog.show', compact('post', 'relatedPosts', 'popularPosts', 'categories'));
    }

}
