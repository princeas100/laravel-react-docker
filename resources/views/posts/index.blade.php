@extends('layouts.app')

@section('title', 'All Posts')
@section('page-title', 'All Posts')
@section('page-description', 'Manage and view all your posts')

@section('content')
<div class="bg-white overflow-hidden shadow rounded-lg">
    <div class="px-4 py-5 sm:p-6">
        @if($posts->count() > 0)
            <div class="grid gap-6">
                @foreach($posts as $post)
                    <article class="bg-gray-50 rounded-lg p-6 border border-gray-200">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-2">
                                    <h2 class="text-xl font-semibold text-gray-900">
                                        <a href="{{ route('posts.show', $post) }}" class="hover:text-blue-600">
                                            {{ $post->title }}
                                        </a>
                                    </h2>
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
                                
                                <p class="text-gray-600 mb-3">
                                    {{ Str::limit($post->content, 200) }}
                                </p>
                                
                                <div class="text-sm text-gray-500">
                                    <span>By {{ $post->author }}</span>
                                    <span class="mx-2">•</span>
                                    <span>{{ $post->created_at->format('M j, Y') }}</span>
                                    @if($post->created_at != $post->updated_at)
                                        <span class="mx-2">•</span>
                                        <span>Updated {{ $post->updated_at->format('M j, Y') }}</span>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="flex space-x-2 ml-4">
                                <a href="{{ route('posts.show', $post) }}" 
                                   class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                    View
                                </a>
                                <a href="{{ route('posts.edit', $post) }}" 
                                   class="text-yellow-600 hover:text-yellow-800 text-sm font-medium">
                                    Edit
                                </a>
                                <form action="{{ route('posts.destroy', $post) }}" 
                                      method="POST" 
                                      class="inline"
                                      onsubmit="return confirm('Are you sure you want to delete this post?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="text-red-600 hover:text-red-800 text-sm font-medium">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="mt-6">
                {{ $posts->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <div class="text-gray-400 text-6xl mb-4">📝</div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No posts yet</h3>
                <p class="text-gray-500 mb-6">Get started by creating your first post.</p>
                <a href="{{ route('posts.create') }}" 
                   class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                    Create First Post
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
