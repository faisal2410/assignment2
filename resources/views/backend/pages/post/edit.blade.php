@extends('backend.layouts.master')
@section('dashboard_content')
<main class="px-4 py-6 sm:px-6 lg:px-8">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Blog Post</h1>
            <p class="text-gray-600">Update your blog post details</p>
        </div>
        <a href="{{ route('dashboard.post.index') }}" 
           class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 flex items-center">
            View Posts
        </a>
    </div>
    
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg font-medium leading-6 text-gray-900">Post Information</h3>
            <p class="mt-1 max-w-2xl text-sm text-gray-500">Update the details for your blog post.</p>
        </div>
        <div class="px-4 py-5 sm:p-6">
            @if($errors->any())
                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-md">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form id="post-form" action="{{ route('dashboard.post.update', $post->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-6 gap-6">
                    <div class="col-span-6 sm:col-span-4">
                        <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
                        <input type="text" name="title" id="title" value="{{ old('title', $post->title) }}" 
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 
                                      focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" 
                               placeholder="Enter post title">
                        @error('title')
                            <p class="text-sm text-red-500">{{ $message }} </p>
                        @enderror
                    </div>

                    <div class="col-span-6 sm:col-span-2">
                        <label for="slug" class="block text-sm font-medium text-gray-700">Slug</label>
                        <input type="text" name="slug" id="slug" value="{{ old('slug', $post->slug) }}" 
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 
                                      focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" 
                               placeholder="post-slug">
                        @error('slug')
                            <p class="text-sm text-red-500">{{ $message }} </p>
                        @enderror
                    </div>

                    <div class="col-span-6">
                        <label for="content" class="block text-sm font-medium text-gray-700">Content</label>
                        <textarea id="content" name="content" rows="6"
                                  class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm 
                                         focus:ring-blue-500 focus:border-blue-500 sm:text-sm" 
                                  placeholder="Write your blog content here...">{{ old('content', $post->content) }}</textarea>
                        @error('content')
                            <p class="text-sm text-red-500">{{ $message }} </p>
                        @enderror
                    </div>

                    <div class="col-span-6 sm:col-span-3">
                        <label for="category_id" class="block text-sm font-medium text-gray-700">Category</label>
                        <select id="category_id" name="category_id"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 
                                       focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            <option value="">-- Select Category --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" 
                                    {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-sm text-red-500">{{ $message }} </p>
                        @enderror
                    </div>

                    <div class="col-span-6 sm:col-span-3">
                        <label for="thumbnail" class="block text-sm font-medium text-gray-700">Featured Image</label>
                        <input type="file" name="thumbnail" id="thumbnail" class="mt-1 py-2.5 block w-full text-sm text-gray-900 border border-gray-300 rounded-md cursor-pointer focus:outline-none">
                        @if($post->thumbnail)
                            <div class="mt-2">
                                <p class="text-sm text-gray-500">Current Image:</p>
                                <img src="{{ asset($post->thumbnail) }}" alt="Thumbnail" class="w-32 h-20 object-cover rounded-md mt-1">
                            </div>
                        @endif
                    </div>

                    <div class="col-span-6 sm:col-span-3">
                        <label class="block text-sm font-medium text-gray-700">Status</label>
                        <div class="mt-2 space-y-2">
                            <div class="flex items-center">
                                <input id="status-published" name="status" type="radio" value="published"
                                       {{ old('status', $post->status) == 'published' ? 'checked' : '' }}
                                       class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300">
                                <label for="status-published" class="ml-3 block text-sm font-medium text-gray-700">
                                    Published
                                </label>
                            </div>
                            <div class="flex items-center">
                                <input id="status-draft" name="status" type="radio" value="draft"
                                       {{ old('status', $post->status) == 'draft' ? 'checked' : '' }}
                                       class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300">
                                <label for="status-draft" class="ml-3 block text-sm font-medium text-gray-700">
                                    Draft
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <a href="{{ route('dashboard.post.index') }}"
                       class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm 
                              font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 
                              focus:ring-offset-2 focus:ring-blue-500">
                        Cancel
                    </a>
                    <button type="submit"
                            class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm 
                                   text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 
                                   focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Update Post
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection
