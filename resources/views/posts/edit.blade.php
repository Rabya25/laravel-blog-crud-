@extends('layouts.app')
@section('title', 'Edit Post')
@section('content')
  <h1>Edit Post</h1>
  <form method="POST" action="{{ route('posts.update', $post) }}">
    @csrf
    @method('PUT')
    <div>
      <label for="title">Title</label>
      <input id="title" name="title" type="text" value="{{ old('title', $post->title) }}">
      @error('title')
        <span style="color:red">{{ $message }}</span>
      @enderror
    </div>
    <div>
      <label for="body">Body</label>
      <textarea id="body" name="body" type="text" rows="6">{{ old('body', $post['body']) }}"</textarea>
      @error('body')
        <span style="color:red">{{ $message }}</span>
      @enderror
    </div>
    <div>
      <label>
        <input type="checkbox" name="published" value="1" @checked(old('published', $post->published ?? false))>
        Published
      </label>
    </div>

    <button type="submit">Update</button>
    <a href="{{ route('posts.index') }}">Cancel</a>
  </form>
@endsection