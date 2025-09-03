@extends('backend.layouts.master')
@section('dashboard_content')
<main class="px-4 py-6 sm:px-6 lg:px-8">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Blog Posts</h1>
            <p class="text-gray-600">Manage and organize your blog posts</p>
        </div>
         <a href="{{ route('dashboard.post.create') }}" 
            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 flex items-center">
            Add Post
        </a>
    </div>
    <div class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <form method="GET" action="{{ route('dashboard.post.index') }}" class="flex-1 flex items-center gap-2">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Search by title or slug"
                   class="w-full sm:w-64 border border-gray-300 rounded-md px-3 py-2 text-sm 
                          focus:ring-blue-500 focus:border-blue-500">

            <select name="status" onchange="this.form.submit()" 
                    class="border border-gray-300 rounded-md px-3 py-2 text-sm 
                           focus:ring-blue-500 focus:border-blue-500">
                <option value="">All Status</option>
                <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
            </select>

            <select name="category" onchange="this.form.submit()"
                    class="border border-gray-300 rounded-md px-3 py-2 text-sm 
                           focus:ring-blue-500 focus:border-blue-500">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->title }}
                    </option>
                @endforeach
            </select>

            <button type="submit" 
                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm">
                Search
            </button>
        </form>
    </div>
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Slug</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Created At</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($posts as $post)
                    <tr>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $post->title }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $post->slug }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $post->category->title ?? 'Uncategorized' }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full 
                                {{ $post->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ ucfirst($post->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $post->created_at->format('d M, Y') }}</td>
                        <td class="px-6 py-4 text-right text-sm font-medium flex justify-end gap-3">
                            <a href="{{ route('dashboard.post.edit', $post->id) }}" 
                               class="text-blue-600 hover:text-blue-900">Edit</a>
                            <form action="{{ route('dashboard.post.destroy', $post->id) }}" method="POST" 
                                  onsubmit="return confirm('Are you sure you want to delete this post?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">
                            No blog posts found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4 bg-gray-50">
            {{ $posts->withQueryString()->links() }}
        </div>
    </div>
</main>
@endsection
