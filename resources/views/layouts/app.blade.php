<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My Blog')</title>
    <nav>
      <a href="{{route('posts.index')}}">Index</a> 
      <a href="{{route('about')}}">About</a>  
    </nav>
</head>
<body>
    @yield('content')
</body>
<footer>
    &copy; {{ date('Y')}} My Blog
    {{ $posts->links() }}
</footer>
</html>
