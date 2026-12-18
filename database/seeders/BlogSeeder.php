<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@blogflow.com')->firstOrFail();
        $author = User::where('email', 'sarah@blogflow.com')->firstOrFail();

        $blogs = [
            [
                'title' => 'Getting Started with Modern Web Development',
                'category' => 'Technology',
                'author' => $admin,
                'excerpt' => 'Explore the latest trends and tools in web development that every developer should know about in 2026.',
                'content' => '<p>Web development has evolved dramatically over the past few years. With new frameworks, tools, and best practices emerging constantly, staying up to date is crucial for every developer.</p><h2>The Rise of Modern Frameworks</h2><p>Modern frameworks have transformed how we build web applications. From React and Vue to newer entrants, the ecosystem continues to grow and mature, offering developers more choices than ever before.</p><blockquote>The best way to predict the future is to create it. Start building today.</blockquote><h2>Key Trends to Watch</h2><p>Server-side rendering, static site generation, and edge computing are reshaping how we think about web architecture. Performance and user experience remain at the forefront of these innovations.</p><p>Understanding these trends will help you make better decisions when building your next project, whether it is a simple blog or a complex web application.</p>',
                'image' => 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=800&h=400&fit=crop',
                'tags' => 'web development, javascript, trends',
                'views' => 1240,
                'status' => 'published',
                'days_ago' => 3,
            ],
            [
                'title' => 'Designing Beautiful User Interfaces',
                'category' => 'Design',
                'author' => $admin,
                'excerpt' => 'A comprehensive guide to creating elegant and user-friendly interfaces that delight your users.',
                'content' => '<p>Great design is not just about aesthetics - it is about creating experiences that are intuitive, accessible, and enjoyable for every user.</p><h2>Principles of Good UI Design</h2><p>Consistency, clarity, and feedback are the pillars of good UI design. When users interact with your interface, they should immediately understand what is happening and what they can do next.</p><h2>Color Theory and Typography</h2><p>The right color palette and typography can make or break your design. Choose colors that complement each other and use typography that enhances readability.</p><blockquote>Design is not just what it looks like and feels like. Design is how it works.</blockquote>',
                'image' => 'https://images.unsplash.com/photo-1561070791-2526d30994b5?w=800&h=400&fit=crop',
                'tags' => 'UI/UX, design, frontend',
                'views' => 892,
                'status' => 'published',
                'days_ago' => 6,
            ],
            [
                'title' => 'Building Responsive Layouts with CSS Grid',
                'category' => 'Technology',
                'author' => $author,
                'excerpt' => 'Master CSS Grid to create complex, responsive layouts with clean and maintainable code.',
                'content' => '<p>CSS Grid has revolutionized how we approach layout design in web development. It provides a two-dimensional system that handles both columns and rows.</p><h2>Why CSS Grid?</h2><p>Unlike Flexbox which is one-dimensional, Grid allows you to create complex layouts with minimal code.</p><h2>Getting Started</h2><p>Start by defining a grid container and setting up your columns and rows. From there, you can place items precisely where you want them.</p>',
                'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=800&h=400&fit=crop',
                'tags' => 'CSS, responsive, layout',
                'views' => 567,
                'status' => 'published',
                'days_ago' => 8,
            ],
            [
                'title' => 'JavaScript Performance Optimization Tips',
                'category' => 'JavaScript',
                'author' => $author,
                'excerpt' => 'Learn practical techniques to make your JavaScript applications faster and more efficient.',
                'content' => '<p>Performance is crucial for user experience. A fast, responsive application keeps users engaged and improves conversion rates.</p><h2>Common Performance Pitfalls</h2><p>Unnecessary re-renders, large bundle sizes, and unoptimized data fetching are some of the most common performance issues developers face.</p><h2>Optimization Strategies</h2><p>Code splitting, lazy loading, memoization, and efficient state management can dramatically improve your application performance.</p>',
                'image' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=800&h=400&fit=crop',
                'tags' => 'JavaScript, performance, optimization',
                'views' => 1034,
                'status' => 'published',
                'days_ago' => 10,
            ],
            [
                'title' => 'Introduction to Responsive Web Design',
                'category' => 'Design',
                'author' => $admin,
                'excerpt' => 'Build websites that look great on every device, from mobile phones to large desktop monitors.',
                'content' => '<p>Responsive web design ensures your website adapts seamlessly to different screen sizes and devices, providing an optimal experience for all users.</p><h2>The Foundation</h2><p>Mobile-first design, flexible grids, and media queries form the foundation of responsive design. Start small and scale up for larger screens.</p>',
                'image' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=800&h=400&fit=crop',
                'tags' => 'responsive, mobile, CSS',
                'views' => 445,
                'status' => 'published',
                'days_ago' => 13,
            ],
            [
                'title' => 'The Art of Clean Code',
                'category' => 'Technology',
                'author' => $admin,
                'excerpt' => 'Write code that is readable, maintainable, and a joy to work with for you and your team.',
                'content' => '<p>Clean code is not just about following rules - it is about crafting code that communicates intent clearly and is easy to maintain over time.</p><h2>Naming Conventions</h2><p>Good names reveal intent. A well-named variable or function eliminates the need for comments and makes the code self-documenting.</p>',
                'image' => 'https://images.unsplash.com/photo-1542831371-29b0f74f9713?w=800&h=400&fit=crop',
                'tags' => 'clean code, best practices, programming',
                'views' => 780,
                'status' => 'published',
                'days_ago' => 17,
            ],
            [
                'title' => 'Designing for Dark Mode',
                'category' => 'Design',
                'author' => $admin,
                'excerpt' => 'A practical guide to building comfortable, accessible dark themes for modern applications.',
                'content' => '<p>Dark mode is no longer a novelty. It is an expectation for modern applications, and doing it well takes more than inverting colors.</p><h2>Choosing a Palette</h2><p>Use softer contrast, layered surfaces, and accent colors that stay readable against dark backgrounds.</p>',
                'image' => 'https://images.unsplash.com/photo-1557682250-33bd709cbe85?w=800&h=400&fit=crop',
                'tags' => 'dark mode, design, accessibility',
                'views' => 0,
                'status' => 'draft',
                'days_ago' => 1,
            ],
            [
                'title' => 'Writing Better Product Stories',
                'category' => 'Business',
                'author' => $author,
                'excerpt' => 'Turn feature lists into narratives that customers actually remember.',
                'content' => '<p>Product stories help teams communicate why a feature matters, not just what it does.</p><h2>Lead With the Reader</h2><p>Start with the problem your reader recognizes, then show how your product fits into their story.</p>',
                'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=800&h=400&fit=crop',
                'tags' => 'storytelling, product, business',
                'views' => 0,
                'status' => 'draft',
                'days_ago' => 2,
            ],
        ];

        foreach ($blogs as $blog) {
            $category = Category::where('name', $blog['category'])->firstOrFail();

            Blog::updateOrCreate(
                ['slug' => Str::slug($blog['title'])],
                [
                    'title' => $blog['title'],
                    'excerpt' => $blog['excerpt'],
                    'content' => $blog['content'],
                    'image' => $blog['image'],
                    'category_id' => $category->id,
                    'user_id' => $blog['author']->id,
                    'tags' => $blog['tags'],
                    'views' => $blog['views'],
                    'status' => $blog['status'],
                    'published_at' => $blog['status'] === 'published' ? now()->subDays($blog['days_ago']) : null,
                ]
            );
        }
    }
}
