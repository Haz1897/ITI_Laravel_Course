<x-app-layout>
    <div class="max-w-xl mx-auto mt-12 px-4 py-8 bg-white rounded-lg shadow-md border border-gray-100">
        <div class="mb-6 text-center">
            <h2 class="text-2xl font-bold text-gray-900 sm:text-3xl">Create a New Post</h2>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded border-s-4 border-red-500 bg-red-50 p-4">
                <ul class="space-y-1 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label for="title" class="block text-xs font-medium text-gray-700 uppercase tracking-wide">Post
                    Title</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" required
                    class="mt-1 w-full rounded-md border-gray-200 bg-white p-3 text-sm text-gray-700 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20" />
            </div>

            <div>
                <label for="image" class="block text-xs font-medium text-gray-700 uppercase tracking-wide">Cover
                    Image</label>
                <input type="file" id="image" name="image"
                    class="mt-1 w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" />
            </div>

            <div>
                <label for="content" class="block text-xs font-medium text-gray-700 uppercase tracking-wide">Content
                    Body</label>
                <textarea id="content" name="content" rows="6" required
                    class="mt-1 w-full rounded-md border-gray-200 bg-white p-3 text-sm text-gray-700 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 resize-y">{{ old('content') }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-4 border-t border-gray-100 pt-4">
                <a href="{{ route('posts.index') }}"
                    class="rounded-md px-4 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-900">Cancel</a>
                <button type="submit"
                    class="inline-block rounded-md bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">Publish
                    Post</button>
            </div>
        </form>
    </div>
</x-app-layout>