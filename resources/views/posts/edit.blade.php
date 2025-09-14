@extends('layouts.app')

@section('title', 'Edit Post: ' . $post->title)
@section('page-title', 'Edit Post')
@section('page-description', 'Update your post details')

@section('content')
<div class="max-w-2xl mx-auto">
    <form action="{{ route('posts.update', $post) }}" method="POST" class="bg-white shadow rounded-lg">
        @csrf
        @method('PUT')
        
        <div class="px-4 py-5 sm:p-6">
            <!-- Title -->
            <div class="mb-6">
                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                    Post Title *
                </label>
                <input type="text" 
                       name="title" 
                       id="title"
                       value="{{ old('title', $post->title) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('title') border-red-300 @enderror"
                       placeholder="Enter post title..."
                       required>
                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Author -->
            <div class="mb-6">
                <label for="author" class="block text-sm font-medium text-gray-700 mb-2">
                    Author *
                </label>
                <input type="text" 
                       name="author" 
                       id="author"
                       value="{{ old('author', $post->author) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('author') border-red-300 @enderror"
                       placeholder="Enter author name..."
                       required>
                @error('author')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Content -->
            <div class="mb-6">
                <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                    Content *
                </label>
                <textarea name="content" 
                          id="content"
                          rows="8"
                          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('content') border-red-300 @enderror"
                          placeholder="Write your post content here..."
                          required>{{ old('content', $post->content) }}</textarea>
                @error('content')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Published -->
            <div class="mb-6">
                <div class="flex items-center">
                    <input type="checkbox" 
                           name="published" 
                           id="published"
                           value="1"
                           {{ old('published', $post->published) ? 'checked' : '' }}
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label for="published" class="ml-2 block text-sm text-gray-700">
                        Published
                    </label>
                </div>
                <p class="mt-1 text-xs text-gray-500">
                    Uncheck to save as draft
                </p>
            </div>

            <!-- Post Info -->
            <div class="bg-gray-50 rounded-md p-4 mb-6">
                <h4 class="text-sm font-medium text-gray-700 mb-2">Post Information</h4>
                <div class="text-xs text-gray-600 space-y-1">
                    <p><strong>Created:</strong> {{ $post->created_at->format('F j, Y \a\t g:i A') }}</p>
                    <p><strong>Last Updated:</strong> {{ $post->updated_at->format('F j, Y \a\t g:i A') }}</p>
                    <p><strong>Status:</strong> {{ $post->published ? 'Published' : 'Draft' }}</p>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="px-4 py-3 bg-gray-50 text-right sm:px-6 rounded-b-lg flex justify-between">
            <a href="{{ route('posts.show', $post) }}" 
               class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                View Post
            </a>
            
            <div class="space-x-3">
                <a href="{{ route('posts.index') }}" 
                   class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Cancel
                </a>
                <button type="submit" 
                        class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Update Post
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
