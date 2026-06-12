<head>
    <script src="{{ asset('scripts/tailwind.js') }}"></script>
</head>

<body class="bg-gray-50 p-5">
    <div class="max-w-xl mx-auto mt-12 px-4 py-8 bg-white rounded-lg shadow-md border border-gray-100">
        <div class="mb-6 text-center">
            <h2 class="text-2xl font-bold text-gray-900 sm:text-3xl">Edit Post</h2>
        </div>

        <form action="{{ route('posts.update', $post['id']) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="title" class="block text-xs font-medium text-gray-700 uppercase tracking-wide">
                    Post Title
                </label>

                <input type="text" id="title" name="title" value="{{ $post['title'] }}"
                    placeholder="e.g., Mastering Tailwind CLI without Node" required
                    class="mt-1 w-full rounded-md border-gray-200 bg-white p-3 text-sm text-gray-700 shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20" />
            </div>

            <div>
                <label for="content" class="block text-xs font-medium text-gray-700 uppercase tracking-wide">
                    Content Body
                </label>

                <textarea id="content" name="content" rows="6" placeholder="Write your post details here..." required
                    class="mt-1 w-full rounded-md border-gray-200 bg-white p-3 text-sm text-gray-700 shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 resize-y">{{ $post['content'] }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-4 border-t border-gray-100 pt-4">
                <a href="{{ route('posts.show', $post['id']) }}"
                    class="rounded-md px-4 py-2.5 text-sm font-medium text-gray-600 transition hover:text-gray-900 focus:outline-none">
                    Cancel
                </a>

                <button type="submit"
                    class="inline-block rounded-md bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 active:bg-indigo-800">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</body>