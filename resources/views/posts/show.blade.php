@extends('layouts.app')
@section('title', $post->title)
@section('content')
  <h1>{{ $post->title }}</h1>
  <small>{{ $post->created_at->diffForHumans() }}</small>
  <p>{{ $post->body }}</p>
  <p><em>{{ $post->published ? 'Published' : 'Draft' }}</em></p>
  <p><em>By {{ $post->user?->name ?? 'Unknown' }}</em></p>

  <p>
    Categories:
    @forelse($post->categories as $cat)
      <span>{{ $cat->name }}</span>
    @empty
      <span>None</span>
    @endforelse
  </p>

  <a href="{{ route('posts.edit', $post) }}">Edit</a>
  <a href="{{ route('posts.index') }}">Back to posts</a>
@endsection