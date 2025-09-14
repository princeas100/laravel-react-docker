<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel with Live Reload</title>
    
    <!-- Vite CSS and JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100">
    <div class="min-h-screen flex flex-col justify-center items-center">
        <div class="max-w-lg mx-auto bg-white rounded-lg shadow-lg p-8">
            <h1 class="text-4xl font-bold text-gray-800 mb-4 text-center">Welcome to Laravel CRUD App</h1>
            <p class="text-gray-600 mb-6 text-center">Your Laravel application with live reload and full CRUD functionality!</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    <p class="text-sm font-medium">✅ Live reload enabled</p>
                    <p class="text-xs">Edit files and see changes instantly!</p>
                </div>
                <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded">
                    <p class="text-sm font-medium">📝 CRUD ready</p>
                    <p class="text-xs">Create, read, update, and delete posts!</p>
                </div>
            </div>
            
            <div class="flex flex-col space-y-3">
                <a href="{{ route('posts.index') }}" 
                   class="w-full bg-blue-600 text-white text-center py-3 px-4 rounded-lg hover:bg-blue-700 transition-colors font-medium">
                    📋 View All Posts
                </a>
                <a href="{{ route('posts.create') }}" 
                   class="w-full bg-green-600 text-white text-center py-3 px-4 rounded-lg hover:bg-green-700 transition-colors font-medium">
                    ✍️ Create New Post
                </a>
            </div>
            
            <div class="mt-6 pt-4 border-t border-gray-200">
                <p class="text-sm text-gray-500 text-center">Current time: <span id="current-time" class="font-mono"></span></p>
            </div>
        </div>
    </div>

    <script>
        // Update time every second to show live reload is working
        function updateTime() {
            document.getElementById('current-time').textContent = new Date().toLocaleTimeString();
        }
        setInterval(updateTime, 1000);
        updateTime();
    </script>
</body>
</html>