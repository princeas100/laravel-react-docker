@extends('layouts.app')

@section('title', $post->title)
@section('page-title', $post->title)

@section('content')
<div class="max-w-4xl mx-auto">
    <article class="bg-white shadow rounded-lg overflow-hidden">
        <!-- Post Header -->
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <div class="flex justify-between items-start">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        @if($post->published)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                Published
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                Draft
                            </span>
                        @endif
                    </div>
                    
                    <div class="text-sm text-gray-600">
                        <span class="font-medium">By {{ $post->author }}</span>
                        <span class="mx-2">•</span>
                        <span>{{ $post->created_at->format('F j, Y \a\t g:i A') }}</span>
                        @if($post->created_at != $post->updated_at)
                            <span class="mx-2">•</span>
                            <span class="text-gray-500">Updated {{ $post->updated_at->format('M j, Y') }}</span>
                        @endif
                    </div>
                </div>
                
                <div class="flex space-x-2">
                    <a href="{{ route('posts.edit', $post) }}" 
                       class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Edit Post
                    </a>
                    <form action="{{ route('posts.destroy', $post) }}" 
                          method="POST" 
                          class="inline"
                          onsubmit="return confirm('Are you sure you want to delete this post?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="inline-flex items-center px-3 py-2 border border-red-300 shadow-sm text-sm leading-4 font-medium rounded-md text-red-700 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            Delete Post
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Post Content -->
        <div class="px-6 py-8">
            <div class="prose prose-lg max-w-none">
                {!! nl2br(e($post->content)) !!}
            </div>
        </div>
    </article>

    <!-- Navigation -->
    <div class="mt-6 flex justify-between">
        <a href="{{ route('posts.index') }}" 
           class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
            ← Back to All Posts
        </a>
        
        <div class="flex space-x-2">
            <a href="{{ route('posts.edit', $post) }}" 
               class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                Edit This Post
            </a>
        </div>
    </div>
</div>
@endsection
