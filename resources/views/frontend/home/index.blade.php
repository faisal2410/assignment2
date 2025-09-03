@extends('layouts.master')
@section('frontend_content')
<section class="bg-gradient-to-r from-blue-500 to-purple-600 text-white py-16">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl md:text-5xl font-bold mb-4">Welcome to IBlog</h2>
        <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto">Discover the latest in technology, programming, and digital innovation</p>
        <form method="GET" action="{{ route('frontend.index') }}" class="flex flex-col sm:flex-row justify-center gap-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search articles..." 
                   class="px-4 py-3 rounded-md text-gray-800 w-full sm:w-96">
            <button type="submit" 
                    class="bg-white text-blue-600 px-6 py-3 rounded-md font-medium hover:bg-gray-100 transition">
                <i class="fas fa-search mr-2"></i> Search
            </button>
        </form>
    </div>
</section>
<section class="py-12">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold mb-8 text-gray-800 border-b pb-2">Featured Posts</h2>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($featuredPosts as $post)
            <div class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-lg transition">
                <img src="{{ asset($post->thumbnail) }}" alt="{{ $post->title }}" 
                     class="w-full h-48 object-cover lg:h-56">
                <div class="p-6">
                    <div class="flex items-center text-sm text-gray-500 mb-2">
                        @if($post->category)
                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-md text-xs">{{ $post->category->title }}</span>
                        <span class="mx-2">•</span>
                        @endif
                        <span>{{ $post->created_at->format('M d, Y') }}</span>
                        <span class="mx-2">•</span>
                        <span>{{ ceil(str_word_count($post->content) / 200) }} min read</span>
                    </div>
                    <h3 class="text-xl font-bold mb-2 text-gray-800">{{ $post->title }}</h3>
                    <p class="text-gray-600 mb-4">{{ Str::limit(strip_tags($post->content), 100) }}</p>
                    <a href="{{ route('frontend.blog.show', $post->slug) }}" 
                       class="text-blue-600 font-medium hover:text-blue-800 transition">Read More</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
<div class="container mx-auto px-4 py-8 flex flex-col lg:flex-row gap-8">
    <main class="lg:w-2/3">
        <h2 class="text-3xl font-bold mb-8 text-gray-800 border-b pb-2">Recent Articles</h2>
        <div class="space-y-8">
            @foreach($recentPosts as $post)
            <article class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-lg transition flex flex-col md:flex-row">
                <img src="{{ asset($post->thumbnail) }}" alt="{{ $post->title }}" 
                     class="md:w-1/3 h-48 md:h-48 object-cover lg:h-56">
                <div class="p-6 md:w-2/3">
                    <div class="flex items-center text-sm text-gray-500 mb-2">
                        @if($post->category)
                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-md text-xs">{{ $post->category->title }}</span>
                        <span class="mx-2">•</span>
                        @endif
                        <span>{{ $post->created_at->format('M d, Y') }}</span>
                        <span class="mx-2">•</span>
                        <span>{{ ceil(str_word_count($post->content) / 200) }} min read</span>
                    </div>
                    <h3 class="text-xl font-bold mb-2 text-gray-800">{{ $post->title }}</h3>
                    <p class="text-gray-600 mb-4">{{ Str::limit(strip_tags($post->content), 150) }}</p>
                    <a href="{{ route('frontend.blog.show', $post->slug) }}" 
                       class="text-blue-600 font-medium hover:text-blue-800 transition">Read More</a>
                </div>
            </article>
            @endforeach
        </div>
        <div class="mt-8 flex justify-center">
            {{ $recentPosts->links() }}
        </div>
    </main>
    <aside class="lg:w-1/3 space-y-8">
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-xl font-bold mb-4 text-gray-800">Categories</h3>
            <div class="space-y-2">
                @foreach($categories as $category)
                <a href="" 
                   class="flex justify-between items-center p-2 hover:bg-gray-100 rounded-md transition">
                    <span class="text-gray-700">{{ $category->title }}</span>
                    <span class="bg-gray-200 text-gray-700 text-xs px-2 py-1 rounded-full">{{ $category->posts_count }}</span>
                </a>
                @endforeach
            </div>
        </div>
    </aside>
</div>
@endsection
