<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $posts = [
            [
                'title' => 'Welcome to Our Blog',
                'content' => 'This is the first post on our new Laravel CRUD application! We\'ve built a complete system with live reload functionality, beautiful Tailwind CSS styling, and all the CRUD operations you need to manage posts effectively.',
                'author' => 'Laravel Developer',
                'published' => true,
            ],
            [
                'title' => 'Getting Started with Laravel CRUD',
                'content' => 'Creating a CRUD application in Laravel is straightforward with the right tools. This post covers the basics of setting up models, controllers, views, and routes to create a fully functional content management system.',
                'author' => 'Jane Smith',
                'published' => true,
            ],
            [
                'title' => 'Live Reload Development',
                'content' => 'One of the best features of modern development is live reload. With Vite integrated into Laravel, you can see your changes instantly without manually refreshing the browser. This significantly speeds up the development process.',
                'author' => 'Dev Team',
                'published' => false,
            ],
            [
                'title' => 'Docker for Laravel Development',
                'content' => 'Using Docker for Laravel development provides a consistent environment across all team members. With PostgreSQL, Redis, and Nginx all containerized, you can spin up the entire application stack with a single command.',
                'author' => 'DevOps Engineer',
                'published' => true,
            ],
            [
                'title' => 'Building Beautiful UIs with Tailwind CSS',
                'content' => 'Tailwind CSS makes it easy to build beautiful, responsive user interfaces quickly. This CRUD application demonstrates how to use Tailwind\'s utility classes to create professional-looking forms, tables, and layouts.',
                'author' => 'UI Designer',
                'published' => false,
            ]
        ];

        foreach ($posts as $postData) {
            Post::create($postData);
        }
    }
}
