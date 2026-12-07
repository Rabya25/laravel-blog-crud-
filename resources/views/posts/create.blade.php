@extends('layouts.app')
@section('title', 'New Post')
@section('content')
  <h1>New Post</h1>
  <form method="POST" action="{{ route('posts.store') }}">
    @csrf
    <div>
      <label for="title">Title</label>
      <input id="title" name="title" type="text" value="{{ old('title') }}">
      @error('title')
        <span style="color:red">{{ $message }}</span>
      @enderror
    </div>
    <div>
      <label for="body">Body</label>
      <textarea name="body" id="body" rows="6"> {{ old('body') }} </textarea>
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
    <button type="submit">Save</button>
    <a href="{{ route('posts.index') }}">Cancel</a>
  </form>
@endsection