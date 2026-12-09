<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;


class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::latest();
        if ($request->has('published')) {
            $query->published();
        }


        $posts = $query->paginate(3)->withQueryString();

        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }


    public function store(StorePostRequest $request)
    {
        $validated = $request->validated();
        $validated['user_id'] = auth()->id();

        Post::create($validated);

        return redirect()->route('posts.index')
            ->with('success', 'Post created.');
    }

    public function show(string $id)
    {
        $post = Post::with(['user', 'categories'])->findOrFail($id);
        return view('posts.show', compact('post'));
    }

    public function edit(string $id)
    {
        $post = Post::findOrFail($id);
        if ($post->user_id !== auth()->id()) {
            abort(403, 'You cannot modify this post.');
        }
        return view('posts.edit', compact('post'));
    }


    public function update(UpdatePostRequest $request, string $id)
    {
        $post = Post::findOrFail($id);
        if ($post->user_id !== auth()->id()) {
            abort(403, 'You cannot modify this post.');
        }
        $post->update($request->validated());
        return redirect()->route('posts.index')
            ->with('success', 'Post updated.');
    }

    public function destroy(string $id)
    {
        $post = Post::findOrFail($id);
        if ($post->user_id !== auth()->id()) {
            abort(403, 'You cannot modify this post.');
        }
        $post->delete();

        return redirect()->route('posts.index')
            ->with('success', 'Post deleted.');
    }
}
