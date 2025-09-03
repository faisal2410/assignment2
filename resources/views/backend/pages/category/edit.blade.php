@extends('backend.layouts.master')
@section('dashboard_content')
<main class="px-4 py-6 sm:px-6 lg:px-8">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Category</h1>
            <p class="text-gray-600">Update category details</p>
        </div>
        <a href="{{ route('dashboard.category.index') }}" 
           class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 flex items-center">
            Back to Categories
        </a>
    </div>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg font-medium leading-6 text-gray-900">Category Information</h3>
            <p class="mt-1 max-w-2xl text-sm text-gray-500">Modify the details of this category.</p>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <form id="category-form" action="{{ route('dashboard.category.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-6 gap-6">
                    <!-- Title -->
                    <div class="col-span-6 sm:col-span-3">
                        <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
                        <input type="text" name="title" id="title" value="{{ old('title', $category->title) }}" 
                               autocomplete="off" 
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 
                                      focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" 
                               placeholder="Enter category title">
                        <p class="mt-1 text-xs text-gray-500">Displayed as the category name</p>
                    </div>

                    <!-- Slug -->
                    <div class="col-span-6 sm:col-span-3">
                        <label for="slug" class="block text-sm font-medium text-gray-700">Slug</label>
                        <input type="text" name="slug" id="slug" value="{{ old('slug', $category->slug) }}" 
                               autocomplete="off" 
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 
                                      focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" 
                               placeholder="category-slug">
                        <p class="mt-1 text-xs text-gray-500">URL-friendly version of the title</p>
                    </div>

                    <!-- Parent Category -->
                    <div class="col-span-6 sm:col-span-3">
                        <label for="parent_id" class="block text-sm font-medium text-gray-700">Parent Category</label>
                        <select name="parent_id" id="parent_id" 
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 
                                       focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            <option value="">-- None (Top Level) --</option>
                            @foreach($categories as $parentCategory)
                                @if($parentCategory->id !== $category->id) {{-- Prevent selecting itself --}}
                                    <option value="{{ $parentCategory->id }}" 
                                        {{ old('parent_id', $category->parent_id) == $parentCategory->id ? 'selected' : '' }}>
                                        {{ $parentCategory->title }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-500">Select a parent category (optional)</p>
                    </div>

                    <!-- Description -->
                    <div class="col-span-6">
                        <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea id="description" name="description" rows="5" 
                                  class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm 
                                         focus:ring-blue-500 outline-none sm:text-sm" 
                                  placeholder="Brief description of this category">{{ old('description', $category->description) }}</textarea>
                        <p class="mt-1 text-xs text-gray-500">This will be shown on the category page</p>
                    </div>

                    <!-- Status -->
                    <div class="col-span-6 sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Status</label>
                        <div class="mt-2 space-y-2">
                            <div class="flex items-center">
                                <input id="status-active" name="status" type="radio" value="active"
                                       {{ old('status', $category->status) === 'active' ? 'checked' : '' }}
                                       class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300">
                                <label for="status-active" class="ml-3 block text-sm font-medium text-gray-700">
                                    Active
                                </label>
                            </div>
                            <div class="flex items-center">
                                <input id="status-inactive" name="status" type="radio" value="inactive"
                                       {{ old('status', $category->status) === 'inactive' ? 'checked' : '' }}
                                       class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300">
                                <label for="status-inactive" class="ml-3 block text-sm font-medium text-gray-700">
                                    Inactive
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="mt-6 flex justify-end space-x-3">
                    <a href="{{ route('dashboard.category.index') }}" 
                       class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm 
                              font-medium text-gray-700 hover:bg-gray-50 focus:outline-none 
                              focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm 
                                   text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 
                                   focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Update Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection
