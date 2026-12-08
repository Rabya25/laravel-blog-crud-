@extends('layouts.app')
@if(session('success'))
  <div style="background:#d1fae5;padding:8px;">{{ session('success') }}</div>
@endif
@section('title', 'All posts')

@section('content')
  <h1>All Posts</h1>

  <p><a href="{{ route('posts.create') }}">+ New Post</a></p>

  @forelse($posts as $post)
    <article>
      <h2> <a href="{{ route('posts.show', $post) }}">{{ $post->title }} </a></h2>
      <p>{{ \Illuminate\Support\Str::limit($post->body, 100) }}</p>
      <small>Created {{ $post->created_at->diffForHumans() }}</small>
      <p>
        <a href="{{ route('posts.edit', $post) }}">Edit</a>
      <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display:inline"
        onsubmit="return confirm('Delete this post?')">
        @csrf
        @method('DELETE')
        <button type="submit">Delete</button>
        <strong>{{ $post->published ? 'Published' : 'Draft' }}</strong>
      </form>
      </p>
      <p>
        <a href="{{ route('posts.index') }}">All</a> |
        <a href="{{ route('posts.index', ['published' => 1]) }}">Published only</a>
      </p>
    </article>
    
    @empty
    <p>No Posts yet.</p>
     {{ $posts->links() }}
    
    @endforelse
    
   
    @endsection