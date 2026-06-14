<head>
    <script src="{{ asset('scripts/tailwind.js') }}"></script>
</head>

<body class="p-5 bg-gray-50">
    <div class="mb-6">
        <a class="group inline-flex items-center gap-4 rounded-full border border-indigo-600 bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-indigo-700 focus-visible:ring-4 focus-visible:ring-indigo-200 focus-visible:outline-none"
           href="{{ route('posts.create') }}">
            <span>Add New Post</span>
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"></path>
            </svg>
        </a>
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-gray-200 border-collapse">
            <thead>
                <tr class="bg-gray-50">
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                        Article Title
                    </th>
                    <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">
                        Author
                    </th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                @foreach ($posts as $post)
                    <tr
                        onclick="window.location='{{ route('posts.show', $post->id) }}'"
                        class="group cursor-pointer bg-white transition-all duration-150 ease-in-out hover:bg-indigo-600"
                    >
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 group-hover:text-white transition-colors duration-150">
                            {{ $post->title }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-500 group-hover:text-indigo-100 transition-colors duration-150 font-medium">
                            {{ $post->user->name ?? 'Unknown User' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
