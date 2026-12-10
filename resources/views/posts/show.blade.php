<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $post->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    @if($post->image_path)
                        <img src="{{ asset('storage/' . $post->img_path) }}" alt="{{ $post->title }}"
                             class="w-full max-w-lg rounded mb-4">
                    @endif

                    <p class="text-sm text-gray-500 mb-4">
                        {{ $post->created_at->diffForHumans() }}
                        @if($post->user)
                            · By {{ $post->user->name }}
                        @endif
                        · <em>{{ $post->published ? 'Published' : 'Draft' }}</em>
                    </p>

                    <div class="prose max-w-none mb-6">
                        {!! nl2br(e($post->body)) !!}
                    </div>

                    <p class="mb-4">
                        <strong>Categories:</strong>
                        @forelse($post->categories as $cat)
                            <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded mr-1">{{ $cat->name }}</span>
                        @empty
                            <span class="text-gray-500">None</span>
                        @endforelse
                    </p>

                    <p class="mt-6">
                        @auth
                            @if($post->user_id === auth()->id())
                                <a href="{{ route('posts.edit', $post) }}" class="text-blue-600">Edit</a> |
                            @endif
                        @endauth
                        <a href="{{ route('posts.index') }}" class="text-blue-600">Back to posts</a>
                    </p>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>