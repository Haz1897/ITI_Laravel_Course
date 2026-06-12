<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function setupPosts()
    {
        if (!session()->has("posts")) {
            $posts = [
                [
                    'id' => 1,
                    'title' => 'Introduction to Laravel Service Containers',
                    'content' => 'Deep dive into how Laravel manages class dependencies and performs powerful dependency injection.'
                ],
                [
                    'id' => 2,
                    'title' => 'Mastering Tailwind CSS Without Node.js',
                    'content' => 'How to leverage the standalone Tailwind CLI executable to compile ultra-fast utility classes.'
                ],
                [
                    'id' => 3,
                    'title' => 'Understanding MySQL Indexing Strategies',
                    'content' => 'Optimize your database query speeds drastically by learning how to properly index primary and foreign keys.'
                ],
                [
                    'id' => 4,
                    'title' => 'Building Fast Desktop Apps with Electron',
                    'content' => 'Combine HTML, CSS, and JavaScript to construct lightweight cross-platform desktop execution engines.'
                ],
                [
                    'id' => 5,
                    'title' => 'The Power of Eloquent Collections',
                    'content' => 'Laravel collections offer a highly fluent wrapper for chaining complex array operations cleanly.'
                ],
                [
                    'id' => 6,
                    'title' => 'Securing API Endpoints with Sanctum',
                    'content' => 'A lightweight token authentication system built tailored specifically for SPAs and simple mobile interfaces.'
                ],
                [
                    'id' => 7,
                    'title' => 'Writing Clean Custom Shell Scripts',
                    'content' => 'Automate tedious server workflows using native Bash scripts combined with tools like awk and sed.'
                ],
                [
                    'id' => 8,
                    'title' => 'Designing Robust Database Schemas',
                    'content' => 'Tips on database normalization and managing high-performance relational tables without duplicate anomalies.'
                ],
                [
                    'id' => 9,
                    'title' => 'Handling Stripe Payment Webhooks Safely',
                    'content' => 'Ensure complete consistency between external payment processing networks and your internal order records.'
                ],
                [
                    'id' => 10,
                    'title' => 'Optimizing Web Performance inside Blade Templates',
                    'content' => 'Minimize layout shifts and clean up standard asset pipelines to achieve seamless browser processing.'
                ]
            ];
            session(['posts' => $posts]);
        }
    }
    public function index()
    {
        $this->setupPosts();
        return view("posts.index", ["posts" => session('posts')]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        return view("posts.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $posts = session('posts', []);

        $nextId = count($posts) > 0 ? max(array_column($posts, 'id')) + 1 : 1;

        $posts[] = [
            'id' => $nextId,
            'title' => $request->input('title'),
            'content' => $request->input('content')
        ];

        session(['posts' => $posts]);

        return redirect()->route('posts.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $foundPost = "";
        foreach (session("posts") as $post) {
            if ($post["id"] == $id) {
                $foundPost = $post;
                break;
            }
        }

        return view("posts.show", ["post" => $foundPost]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $foundPost = "";
        foreach (session("posts") as $post) {
            if ($post["id"] == $id) {
                $foundPost = $post;
                break;
            }
        }

        return view("posts.edit", ["post" => $foundPost]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $posts = session('posts', []);

        foreach ($posts as &$post) {
            if ($post['id'] == $id) {
                $post['title'] = $request->input('title');
                $post['content'] = $request->input('content');
                break;
            }
        }

        session(['posts' => $posts]);

        return redirect()->route('posts.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $posts = session('posts', []);

        foreach ($posts as $key => $post) {
            if ($post['id'] == $id) {
                unset($posts[$key]);
                break;
            }
        }

        session(['posts' => array_values($posts)]);

        return redirect()->route('posts.index');
    }
}
