<head>
    <script src="{{ asset('scripts/tailwind.js') }}"></script>
</head>

<body class="bg-gray-50 p-5">
    <div class="max-w-xl mx-auto mt-12 px-4 py-8 bg-white rounded-lg shadow-md border border-gray-100">
        <div class="mb-6 text-center">
            <h2 class="text-2xl font-bold text-gray-900 sm:text-3xl">Create a New Post</h2>
            <p class="mt-1 text-sm text-gray-500">Share your thoughts or updates with the community.</p>
        </div>

        <form action="{{ route('posts.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="user_id" class="block text-xs font-medium text-gray-700 uppercase tracking-wide">
                    Post Author
                </label>
                <select id="user_id" name="user_id" required
                    class="mt-1 w-full rounded-md border-gray-200 bg-white p-3 text-sm text-gray-700 shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    <option value="" disabled selected>Select the user creating this post</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="title" class="block text-xs font-medium text-gray-700 uppercase tracking-wide">
                    Post Title
                </label>
                <input type="text" id="title" name="title" placeholder="e.g., Mastering Tailwind CLI without Node"
                    required
                    class="mt-1 w-full rounded-md border-gray-200 bg-white p-3 text-sm text-gray-700 shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20" />
            </div>

            <div>
                <label smash for="content" class="block text-xs font-medium text-gray-700 uppercase tracking-wide">
                    Content Body
                </label>
                <textarea id="content" name="content" rows="6" placeholder="Write your post details here..." required
                    class="mt-1 w-full rounded-md border-gray-200 bg-white p-3 text-sm text-gray-700 shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 resize-y"></textarea>
            </div>

            <div class="flex items-center justify-end gap-4 border-t border-gray-100 pt-4">
                <a href="{{ route('posts.index') }}"
                    class="rounded-md px-4 py-2.5 text-sm font-medium text-gray-600 transition hover:text-gray-900 focus:outline-none">
                    Cancel
                </a>
                <button type="submit"
                    class="inline-block rounded-md bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 active:bg-indigo-800">
                    Publish Post
                </button>
            </div>
        </form>
    </div>
</body>