<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Post
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <form method="POST" action="{{ route('posts.update', $post) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="title" class="block font-medium">Title</label>
                            <input id="title" name="title" type="text"
                                   value="{{ old('title', $post->title) }}"
                                   class="w-full border-gray-300 rounded shadow-sm">
                            @error('title')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="body" class="block font-medium">Body</label>
                            <textarea id="body" name="body" rows="6"
                                      class="w-full border-gray-300 rounded shadow-sm">{{ old('body', $post->body) }}</textarea>
                            @error('body')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="published" value="1"
                                       @checked(old('published', $post->published))>
                                <span class="ml-2">Published</span>
                            </label>
                        </div>

                              <div class="mb-4">
                                 <label for="image" class="block font-medium">Image (optional)</label>
                                 <input id="image" name="image" type="file" accept="image/*"
                                   class="w-full border-gray-300 rounded shadow-sm">
                               @error('image')
                               <span class="text-red-600 text-sm">{{ $message }}</span>
                                 @enderror
                            </div>

                        <div class="flex gap-4">
                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
                            <a href="{{ route('posts.index') }}" class="text-gray-600 py-2">Cancel</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>