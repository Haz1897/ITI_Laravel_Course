<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StorePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::withTrashed()->with(['user', 'image'])->paginate(15);
        $response = ['success' => true, 'message' => 'Posts fetched', 'data' => PostResource::collection($posts)];
        return $response;
    }
    public function show(string $id)
    {
        $post = Post::withTrashed()->with(['user', 'image'])->findOrFail($id);
        if (!$post) {
            $response = ['success' => false, 'message' => 'Post not found'];
        } else {
            $response = ['success' => true, 'message' => 'Post found', 'data' => new PostResource($post)];
        }

        return $response;
    }
    public function store(StorePostRequest $request)
    {
        $post = Post::create([
            'user_id' => $request->input('user_id'),
            'title' => $request->input('title'),
            'content' => $request->input('content')
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('posts', 'public');
            $post->image()->create(['path' => $path]);
        }
        $response = ['success' => true, 'message' => 'Added post'];
        return $response;
    }
}
