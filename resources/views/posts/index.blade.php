<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            All Posts
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    @if(session('success'))
                        <div class="mb-4 bg-green-100 p-3 rounded">{{ session('success') }}</div>
                    @endif

                    <p class="mb-4">
                        <a href="{{ route('posts.create') }}" class="text-blue-600">+ New Post</a>
                        <span class="mx-2">|</span>
                        <a href="{{ route('posts.index') }}" class="text-blue-600">All</a>
                        <span class="mx-2">|</span>
                        <a href="{{ route('posts.index', ['published' => 1]) }}" class="text-blue-600">Published
                            only</a>
                    </p>

                    @forelse($posts as $post)
                        <article class="mb-6 border-b pb-4">
                            @if($post->img_path)
                                <img src="{{ asset('storage/' . $post->img_path) }}" alt="{{ $post->title }}"
                                    class="w-32 h-32 object-cover rounded mb-2">
                            @endif
                            <h2 class="text-xl font-bold">
                                <a href="{{ route('posts.show', $post) }}" class="text-blue-600">{{ $post->title }}</a>
                            </h2>
                            <p class="my-2">{{ \Illuminate\Support\Str::limit($post->body, 100) }}</p>
                            <small class="text-gray-500">{{ $post->created_at->diffForHumans() }}</small>
                            <p class="mt-2">
                                <a href="{{ route('posts.edit', $post) }}" class="text-blue-600">Edit</a>
                            <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display:inline"
                                onsubmit="return confirm('Delete this post?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600">Delete</button>
                            </form>
                            <strong class="ml-2">{{ $post->published ? 'Published' : 'Draft' }}</strong>
                            </p>
                        </article>
                    @empty
                        <p>No posts yet.</p>
                    @endforelse

                    <div class="mt-6">{{ $posts->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>