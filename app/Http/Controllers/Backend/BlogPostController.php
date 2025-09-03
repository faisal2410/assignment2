<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogPostController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();

        $query = Post::query();

        if ($search = $request->input('search')) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($categoryId = $request->input('category')) {
            $query->where('category_id', $categoryId);
        }

        $posts = $query->paginate(10)->withQueryString();

        return view('backend.pages.post.index', [
            'categories' => $categories,
            'posts' => $posts,
        ]);
    }

    public function create(){
        $categories = Category::all();
        return view('backend.pages.post.create', [
            'categories' => $categories
        ]);
    }

  public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:posts,slug',
            'category_id' => 'required|exists:categories,id',
            'thumbnail' => 'required',
            'content' => 'required|string',
            'status' => 'in:draft,published',
        ]);

        $post = new Post();
        $post->title = $request->input('title');
        $post->slug = $request->input('slug') ?: Str::slug($request->input('title'));
        $post->category_id = $request->input('category_id');
        $post->content = $request->input('content');
        $post->status = $request->input('status', 'draft');

        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('thumbnails', 'public');
            $post->thumbnail = $path;
        }

        $post->user_id = 1;

        $post->save();

        return redirect()->route('dashboard.post.index')->with('success', 'Post created successfully.');
    }

    public function edit($id){
        $post = Post::findOrFail($id);
        $categories = Category::all();
        return view('backend.pages.post.edit', [
            'post' => $post,
            'categories' => $categories
        ]);
    }

    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:posts,slug,' . $post->id,
            'category_id' => 'nullable|exists:categories,id',
            'content' => 'required|string',
            'status' => 'nullable|in:draft,published',
        ]);

        $post->title = $request->input('title');
        $post->slug = $request->input('slug') ?: Str::slug($request->input('title'));
        $post->category_id = $request->input('category_id');
        $post->content = $request->input('content');
        $post->status = $request->input('status', 'draft');

        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('thumbnails', 'public');
            $post->thumbnail = $path;
        }

        $post->save();

        return redirect()->route('dashboard.post.index')->with('success', 'Post updated successfully.');
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);

        if ($post->thumbnail) {
            if(file_exists(storage_path('app/public/' . $post->thumbnail))){
                Storage::disk('public')->delete($post->thumbnail);
            }
        }
        $post->delete();

        return redirect()->route('dashboard.post.index')->with('success', 'Post deleted successfully.');
    }


}
