<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Resources\PostResource;
use App\Http\Controllers\Controller;

class PostController extends Controller
{
    public function index()
    {
        return PostResource::collection(Post::with('user')->latest()->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string', 'body' => 'required|string',
        ]);

        $post = auth()->user()->posts()->create($validated);
        return new PostResource($post);
    }

    public function show(Post $post)
    {
        $this->authorize('view', $post); // optional: if using policies
        return new PostResource($post->load('user'));
    }

    public function update(Request $request, Post $post)
    {
        $this->authorize('update', $post); // optional
        $post->update($request->only('title', 'body'));
        return new PostResource($post);
    }

    public function destroy(Post $post)
    {
        $this->authorize('delete', $post); // optional
        $post->delete();
        return response()->json(['message' => 'Deleted']);
    }
}

