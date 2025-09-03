<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{

   public function index(Request $request)
    {
        $query = Category::with('parent');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                ->orWhere('slug', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $categories = $query->paginate(10);

        $categories->appends($request->all());

        return view('backend.pages.category.index', compact('categories'));
    }


    public function create(){
        $categories = Category::paginate(10);
        return view('backend.pages.category.create', [
            'categories' => $categories
        ]);
    }

    public function store(Request $request){
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:categories,slug',
            'parent_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
        ]);

        $category = new Category();
        $category->title = $request->input('title');
        $category->slug = $request->input('slug') ?: Str::slug($request->input('title'));
        $category->parent_id = $request->input('parent_id');
        $category->description = $request->input('description');
        $category->status = $request->input('status', 'active');
        $category->save();

        return redirect()->route('dashboard.category.index')->with('success', 'Category created successfully.');
    }

    public function edit($id){
        $category = Category::findOrFail($id);
        $categories = Category::all();
        return view('backend.pages.category.edit', [
            'category' => $category,
            'categories' => $categories
        ]);
    }

    public function update(Request $request, $id){
        $category = Category::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:categories,slug,'.$category->id,
            'parent_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
        ]);

        $category->title = $request->input('title');
        $category->slug = $request->input('slug') ?: Str::slug($request->input('title'));
        $category->parent_id = $request->input('parent_id');
        $category->description = $request->input('description');
        $category->status = $request->input('status', 'active');
        $category->save();

        return redirect()->route('dashboard.category.index')->with('success', 'Category updated successfully.');
    }

    public function destroy($id){
        $category = Category::findOrFail($id);
        $category->delete();
        return redirect()->route('dashboard.category.index')->with('success', 'Category deleted successfully.');
    }
}
