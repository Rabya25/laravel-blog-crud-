@extends('layouts.app')
@section('title', $post->title)
@section('content')
  <h1>{{ $post->title }}</h1>
  <small>{{ $post->created_at->diffForHumans() }}</small>
  <p>{{ $post->body }}</p>

  <a href="{{ route('posts.edit', $post) }}">Edit</a>
  <a href="{{ route('posts.index') }}">Back to posts</a>
  @endsection